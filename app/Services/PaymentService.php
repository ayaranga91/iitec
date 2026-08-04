<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentProof;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function __construct(
        private readonly OrderStatusHistoryService $orderStatusHistoryService,
        private readonly CommerceNotificationService $notificationService,
    ) {
    }

    public function syncProof(Order $order, array $payload, ?UploadedFile $proofFile = null): ?PaymentProof
    {
        if (! in_array($order->payment_method, ['transferencia_bancaria', 'yape', 'plin'], true)) {
            return null;
        }

        $proof = DB::transaction(function () use ($order, $payload, $proofFile) {
            $proof = $order->paymentProof()->firstOrNew();

            if ($proofFile) {
                $this->deleteProofImage($proof->proof_image);
                $proof->proof_image = $proofFile->store('payments/proofs', 'public');
            }

            $proof->fill([
                'payment_method' => $order->payment_method,
                'amount' => $payload['amount'] ?? $order->total,
                'operation_number' => $payload['operation_number'] ?? null,
                'customer_note' => $payload['customer_note'] ?? null,
                'status' => $proof->exists ? PaymentProof::STATUS_SENT : PaymentProof::STATUS_SENT,
                'admin_note' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ]);
            $proof->order()->associate($order);
            $proof->save();

            $order->update([
                'payment_status' => Order::PAYMENT_SENT,
            ]);

            return $proof->fresh(['reviewer', 'order']);
        });

        $this->notificationService->sendPaymentProofSubmitted($proof);

        return $proof;
    }

    public function approve(PaymentProof $proof, User $reviewer, ?string $adminNote = null): PaymentProof
    {
        $approvedProof = DB::transaction(function () use ($proof, $reviewer, $adminNote) {
            $previousStatus = $proof->order->status;

            $proof->update([
                'status' => PaymentProof::STATUS_APPROVED,
                'admin_note' => $adminNote,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);

            $proof->order->update([
                'payment_status' => Order::PAYMENT_APPROVED,
                'status' => Order::STATUS_PAID,
                'paid_at' => now(),
            ]);

            $this->orderStatusHistoryService->record(
                order: $proof->order,
                previousStatus: $previousStatus,
                newStatus: Order::STATUS_PAID,
                user: $reviewer,
                note: $adminNote ?: 'Pago aprobado manualmente.',
            );

            return $proof->fresh(['order', 'reviewer']);
        });

        $this->notificationService->sendPaymentApproved($approvedProof);

        return $approvedProof;
    }

    public function reject(PaymentProof $proof, User $reviewer, string $adminNote): PaymentProof
    {
        if (blank($adminNote)) {
            throw ValidationException::withMessages([
                'admin_note' => 'Debes indicar el motivo del rechazo.',
            ]);
        }

        $rejectedProof = DB::transaction(function () use ($proof, $reviewer, $adminNote) {
            $previousStatus = $proof->order->status;

            $proof->update([
                'status' => PaymentProof::STATUS_REJECTED,
                'admin_note' => $adminNote,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);

            $proof->order->update([
                'payment_status' => Order::PAYMENT_REJECTED,
                'status' => Order::STATUS_PENDING,
                'paid_at' => null,
            ]);

            $this->orderStatusHistoryService->record(
                order: $proof->order,
                previousStatus: $previousStatus,
                newStatus: Order::STATUS_PENDING,
                user: $reviewer,
                note: $adminNote,
            );

            return $proof->fresh(['order', 'reviewer']);
        });

        $this->notificationService->sendPaymentRejected($rejectedProof);

        return $rejectedProof;
    }

    private function deleteProofImage(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}

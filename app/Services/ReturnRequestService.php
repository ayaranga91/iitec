<?php

namespace App\Services;

use App\Models\AdminNotification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ReturnRequest;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class ReturnRequestService
{
    public function __construct(
        private readonly AdminNotificationService $adminNotificationService,
    ) {
    }

    public function create(Order $order, array $payload, ?User $user = null): ReturnRequest
    {
        if ($order->status !== Order::STATUS_DELIVERED) {
            throw ValidationException::withMessages([
                'order' => 'Solo puedes solicitar devoluciones o cambios en pedidos entregados.',
            ]);
        }

        $orderItem = $this->resolveOrderItem($order, $payload['order_item_id'] ?? null);

        if ($this->hasActiveRequest($order, $orderItem)) {
            throw ValidationException::withMessages([
                'order_item_id' => 'Ya existe una solicitud activa para este producto.',
            ]);
        }

        $returnRequest = ReturnRequest::query()->create([
            'order_id' => $order->id,
            'order_item_id' => $orderItem?->id,
            'user_id' => $user?->id,
            'type' => $payload['type'],
            'reason' => $payload['reason'],
            'description' => $payload['description'],
            'status' => ReturnRequest::STATUS_PENDING,
        ]);

        $this->adminNotificationService->create(
            type: 'return_request.created.'.$returnRequest->id,
            title: 'Nueva solicitud de devolucion/cambio',
            message: 'El pedido '.$order->number.' registro una solicitud de '.$returnRequest->type_label.'.',
            url: route('admin.returns.show', $returnRequest),
            severity: AdminNotification::SEVERITY_WARNING,
            createdBy: $user,
        );

        return $returnRequest;
    }

    public function updateStatus(ReturnRequest $returnRequest, array $payload, User $reviewer): ReturnRequest
    {
        $status = $payload['status'];

        $returnRequest->update([
            'status' => $status,
            'admin_note' => $payload['admin_note'] ?? null,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => Carbon::now(),
        ]);

        return $returnRequest->fresh(['order', 'orderItem', 'user', 'reviewer']);
    }

    public function paginateForAdmin(array $filters): LengthAwarePaginator
    {
        return ReturnRequest::query()
            ->with(['order', 'orderItem.product', 'user', 'reviewer'])
            ->when(filled($filters['status'] ?? null), fn (Builder $query) => $query->where('status', $filters['status']))
            ->when(filled($filters['type'] ?? null), fn (Builder $query) => $query->where('type', $filters['type']))
            ->when(filled($filters['date_from'] ?? null), fn (Builder $query) => $query->whereDate('created_at', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn (Builder $query) => $query->whereDate('created_at', '<=', $filters['date_to']))
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    private function resolveOrderItem(Order $order, mixed $orderItemId): ?OrderItem
    {
        if (blank($orderItemId)) {
            return null;
        }

        $orderItem = $order->items()->whereKey($orderItemId)->first();

        if (! $orderItem) {
            throw ValidationException::withMessages([
                'order_item_id' => 'El producto seleccionado no pertenece al pedido.',
            ]);
        }

        return $orderItem;
    }

    private function hasActiveRequest(Order $order, ?OrderItem $orderItem): bool
    {
        return ReturnRequest::query()
            ->where('order_id', $order->id)
            ->when($orderItem, fn (Builder $query) => $query->where('order_item_id', $orderItem->id), fn (Builder $query) => $query->whereNull('order_item_id'))
            ->whereIn('status', ReturnRequest::activeStatuses())
            ->exists();
    }
}

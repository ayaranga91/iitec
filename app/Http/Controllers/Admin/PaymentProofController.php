<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewPaymentProofRequest;
use App\Models\Order;
use App\Models\PaymentProof;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentProofController extends Controller
{
    public function index(Request $request): View
    {
        $proofs = PaymentProof::query()
            ->with(['order.customer', 'reviewer'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('payment_method'), fn ($query) => $query->where('payment_method', $request->string('payment_method')))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->date('date_to')))
            ->when($request->filled('customer'), function ($query) use ($request) {
                $term = trim((string) $request->string('customer'));

                $query->whereHas('order', function ($orderQuery) use ($term) {
                    $orderQuery->where(function ($builder) use ($term) {
                        $builder
                            ->where('number', 'like', "%{$term}%")
                            ->orWhere('customer_email', 'like', "%{$term}%")
                            ->orWhere('first_name', 'like', "%{$term}%")
                            ->orWhere('last_name', 'like', "%{$term}%");
                    });
                });
            })
            ->orderByRaw("CASE WHEN status IN ('pendiente', 'enviado') THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.payments.index', [
            'proofs' => $proofs,
            'filters' => $request->only(['status', 'payment_method', 'date_from', 'date_to', 'customer']),
            'statuses' => PaymentProof::statuses(),
            'methods' => Order::paymentMethods(),
        ]);
    }

    public function show(PaymentProof $paymentProof): View
    {
        return view('admin.payments.show', [
            'paymentProof' => $paymentProof->load([
                'order.items.product',
                'order.shippingAddress',
                'order.customer',
                'reviewer',
            ]),
            'statuses' => PaymentProof::statuses(),
        ]);
    }

    public function review(
        ReviewPaymentProofRequest $request,
        PaymentProof $paymentProof,
        PaymentService $paymentService
    ): RedirectResponse {
        try {
            if ($request->validated('action') === 'approve') {
                $paymentService->approve($paymentProof, $request->user(), $request->validated('admin_note'));

                return redirect()
                    ->route('admin.payments.show', $paymentProof)
                    ->with('success', 'Pago aprobado correctamente.');
            }

            $paymentService->reject(
                $paymentProof,
                $request->user(),
                (string) $request->validated('admin_note')
            );

            return redirect()
                ->route('admin.payments.show', $paymentProof)
                ->with('success', 'Pago rechazado correctamente.');
        } catch (ValidationException $exception) {
            return back()
                ->withErrors($exception->errors())
                ->withInput()
                ->with('error', 'No fue posible procesar la revisión del comprobante.');
        }
    }
}

<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StorePaymentProofRequest;
use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;

class PaymentProofController extends Controller
{
    public function store(StorePaymentProofRequest $request, Order $order, PaymentService $paymentService): RedirectResponse
    {
        $this->authorize('view', $order);

        if (! $order->acceptsPaymentProof()) {
            return back()->with('error', 'Este pedido no admite nuevos comprobantes en su estado actual.');
        }

        $paymentService->syncProof(
            $order,
            $request->validated(),
            $request->file('proof_image')
        );

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('success', 'Comprobante enviado correctamente. Revisaremos el pago a la brevedad.');
    }
}

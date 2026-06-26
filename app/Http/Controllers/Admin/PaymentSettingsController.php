<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePaymentSettingsRequest;
use App\Services\PaymentSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentSettingsController extends Controller
{
    public function edit(Request $request, PaymentSettingsService $paymentSettings): View
    {
        abort_unless($request->user()?->hasAnyRole(['super_admin', 'admin']), 403);

        return view('admin.settings.payments', [
            'settings' => $paymentSettings->all(),
            'methods' => $paymentSettings->methodDefinitions(),
        ]);
    }

    public function update(
        UpdatePaymentSettingsRequest $request,
        PaymentSettingsService $paymentSettings
    ): RedirectResponse {
        $payload = [];

        foreach (array_keys($paymentSettings->defaults()) as $key) {
            $payload[$key] = is_bool($paymentSettings->defaults()[$key])
                ? $request->boolean($key)
                : $request->input($key);
        }

        $paymentSettings->update(
            $payload,
            $request->file('payment.yape.qr'),
            $request->file('payment.plin.qr')
        );

        return redirect()
            ->route('admin.payment-settings.edit')
            ->with('success', 'Configuracion de pagos actualizada correctamente.');
    }
}

<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePaymentSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasAnyRole(['super_admin', 'admin']);
    }

    public function rules(): array
    {
        return [
            'payment.methods.contra_entrega.active' => ['nullable', 'boolean'],
            'payment.methods.transferencia_bancaria.active' => ['nullable', 'boolean'],
            'payment.methods.yape.active' => ['nullable', 'boolean'],
            'payment.methods.plin.active' => ['nullable', 'boolean'],
            'payment.transfer.bank' => ['nullable', 'string', 'max:120'],
            'payment.transfer.account_holder' => ['nullable', 'string', 'max:120'],
            'payment.transfer.account_number' => ['nullable', 'string', 'max:80'],
            'payment.transfer.cci' => ['nullable', 'string', 'max:80'],
            'payment.transfer.currency' => ['nullable', 'string', 'max:10'],
            'payment.transfer.instructions' => ['nullable', 'string'],
            'payment.yape.number' => ['nullable', 'string', 'max:40'],
            'payment.yape.account_holder' => ['nullable', 'string', 'max:120'],
            'payment.yape.qr' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'payment.plin.number' => ['nullable', 'string', 'max:40'],
            'payment.plin.account_holder' => ['nullable', 'string', 'max:120'],
            'payment.plin.qr' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'notifications.admin_email' => ['nullable', 'email', 'max:255'],
            'notifications.customer_order_created' => ['nullable', 'boolean'],
            'notifications.customer_payment_approved' => ['nullable', 'boolean'],
            'notifications.customer_payment_rejected' => ['nullable', 'boolean'],
            'notifications.customer_order_status_changed' => ['nullable', 'boolean'],
            'notifications.customer_order_cancelled' => ['nullable', 'boolean'],
            'notifications.admin_order_created' => ['nullable', 'boolean'],
            'notifications.admin_payment_proof_uploaded' => ['nullable', 'boolean'],
        ];
    }
}

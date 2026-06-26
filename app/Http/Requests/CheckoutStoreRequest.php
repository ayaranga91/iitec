<?php

namespace App\Http\Requests;

use App\Services\PaymentSettingsService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CheckoutStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $activeMethods = app(PaymentSettingsService::class)->activeMethodKeys();

        return [
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'document_type' => ['nullable', 'in:DNI,RUC'],
            'document_number' => ['nullable', 'string', 'max:20'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'address_line_1' => ['nullable', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:120'],
            'province' => ['required', 'string', 'max:120'],
            'district' => ['required', 'string', 'max:120'],
            'reference' => ['nullable', 'string', 'max:255'],
            'delivery_method' => ['required', 'in:recojo_tienda,delivery'],
            'payment_method' => ['required', Rule::in($activeMethods)],
            'notes' => ['nullable', 'string'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'operation_number' => ['nullable', 'string', 'max:120'],
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'customer_note' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $activeMethods = app(PaymentSettingsService::class)->activeMethodKeys();

            if ($activeMethods === []) {
                $validator->errors()->add('payment_method', 'No hay metodos de pago disponibles en este momento.');
            }

            if ($this->input('delivery_method') === 'delivery' && blank($this->input('address_line_1'))) {
                $validator->errors()->add('address_line_1', 'La direccion es obligatoria para delivery.');
            }

            if (in_array($this->input('payment_method'), ['transferencia_bancaria', 'yape', 'plin'], true)) {
                if (! $this->hasFile('proof_image')) {
                    $validator->errors()->add('proof_image', 'Debes adjuntar el comprobante para este metodo de pago.');
                }

                if (blank($this->input('operation_number'))) {
                    $validator->errors()->add('operation_number', 'Debes indicar el numero de operacion para este metodo de pago.');
                }
            }
        });
    }
}

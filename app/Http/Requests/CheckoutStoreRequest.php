<?php

namespace App\Http\Requests;

use App\Services\ShippingService;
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

    protected function prepareForValidation(): void
    {
        $tipoComprobante = $this->input('tipo_comprobante', 'boleta');
        $tipoDocumento = $this->input('tipo_documento') ?: $this->input('document_type');
        $numeroDocumento = $this->input('numero_documento') ?: $this->input('document_number');

        $this->merge([
            'tipo_comprobante' => $tipoComprobante,
            'tipo_documento' => $tipoDocumento,
            'numero_documento' => $numeroDocumento,
            'document_type' => $tipoDocumento,
            'document_number' => $numeroDocumento,
        ]);
    }

    public function rules(): array
    {
        $activeMethods = app(PaymentSettingsService::class)->activeMethodKeys();

        return [
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'tipo_comprobante' => ['required', 'in:boleta,factura'],
            'tipo_documento' => ['nullable', 'in:DNI,RUC'],
            'numero_documento' => ['nullable', 'string', 'max:30'],
            'razon_social' => ['nullable', 'string', 'max:255'],
            'nombre_comercial' => ['nullable', 'string', 'max:255'],
            'direccion_fiscal' => ['nullable', 'string', 'max:255'],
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
            'shipping_method_id' => ['nullable', 'integer', 'exists:shipping_methods,id'],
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

            if ($this->input('tipo_comprobante') === 'boleta') {
                if ($this->input('tipo_documento') !== 'DNI') {
                    $validator->errors()->add('tipo_documento', 'Para boleta debes indicar DNI.');
                }

                if (blank($this->input('numero_documento'))) {
                    $validator->errors()->add('numero_documento', 'El numero de DNI es obligatorio para boleta.');
                }
            }

            if ($this->input('tipo_comprobante') === 'factura') {
                if ($this->input('tipo_documento') !== 'RUC') {
                    $validator->errors()->add('tipo_documento', 'Para factura debes indicar RUC.');
                }

                if (blank($this->input('numero_documento'))) {
                    $validator->errors()->add('numero_documento', 'El numero de RUC es obligatorio para factura.');
                }

                if (blank($this->input('razon_social'))) {
                    $validator->errors()->add('razon_social', 'La razon social es obligatoria para factura.');
                }

                if (blank($this->input('direccion_fiscal'))) {
                    $validator->errors()->add('direccion_fiscal', 'La direccion fiscal es obligatoria para factura.');
                }
            }

            try {
                $method = app(ShippingService::class)->resolveCheckoutMethod(
                    shippingMethodId: $this->filled('shipping_method_id') ? (int) $this->input('shipping_method_id') : null,
                    legacyDeliveryMethod: (string) $this->input('delivery_method', 'delivery'),
                );
            } catch (\Illuminate\Validation\ValidationException $exception) {
                foreach ($exception->errors() as $field => $messages) {
                    foreach ($messages as $message) {
                        $validator->errors()->add($field, $message);
                    }
                }

                return;
            }

            if ($method->type === 'delivery' && blank($this->input('address_line_1'))) {
                $validator->errors()->add('address_line_1', 'La direccion es obligatoria para delivery.');
            }

            if ($method->type === 'delivery' && blank($this->input('department'))) {
                $validator->errors()->add('department', 'El departamento es obligatorio para delivery.');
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

<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewPaymentProofRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canAny(['gestionar pedidos', 'gestionar pagos']);
    }

    public function rules(): array
    {
        return [
            'action' => ['required', Rule::in(['approve', 'reject'])],
            'admin_note' => ['nullable', 'string'],
        ];
    }
}

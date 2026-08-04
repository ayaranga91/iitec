<?php

namespace App\Http\Requests\Admin;

use App\Models\ReturnRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReturnRequestStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('gestionar pedidos');
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(ReturnRequest::statuses())],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('gestionar pedidos');
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(Order::statuses())],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}

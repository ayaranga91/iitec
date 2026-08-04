<?php

namespace App\Http\Requests\Admin;

use App\Models\ProductQuestion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductQuestionModerationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('gestionar productos');
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([ProductQuestion::STATUS_ANSWERED, ProductQuestion::STATUS_REJECTED])],
            'answer' => ['nullable', 'string', 'max:3000'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}

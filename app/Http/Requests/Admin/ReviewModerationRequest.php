<?php

namespace App\Http\Requests\Admin;

use App\Models\ProductReview;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewModerationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('gestionar productos');
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([ProductReview::STATUS_APPROVED, ProductReview::STATUS_REJECTED])],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}

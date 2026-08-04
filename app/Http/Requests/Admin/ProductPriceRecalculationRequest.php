<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductPriceRecalculationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('gestionar productos');
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'manual_only' => $this->boolean('manual_only'),
            'include_variants' => $this->boolean('include_variants'),
            'force' => $this->boolean('force'),
        ]);
    }

    public function rules(): array
    {
        return [
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'tag_id' => ['nullable', 'integer', 'exists:product_tags,id'],
            'manual_only' => ['required', 'boolean'],
            'include_variants' => ['required', 'boolean'],
            'force' => ['required', 'boolean'],
        ];
    }
}

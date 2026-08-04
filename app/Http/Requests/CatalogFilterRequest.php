<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CatalogFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'q' => trim((string) $this->input('q')),
            'in_stock' => $this->boolean('in_stock'),
            'on_sale' => $this->boolean('on_sale'),
            'category' => $this->input('category') ?: null,
            'brand' => $this->input('brand') ?: null,
            'tags' => array_values(array_filter((array) $this->input('tags', []))),
            'option_values' => array_values(array_filter((array) $this->input('option_values', []))),
            'attributes' => collect((array) $this->input('attributes', []))
                ->map(fn ($values) => array_values(array_filter((array) $values, fn ($value) => $value !== null && $value !== '')))
                ->filter(fn ($values) => $values !== [])
                ->all(),
            'sort' => $this->input('sort') ?: 'recent',
        ]);
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'brand' => ['nullable', 'integer', 'exists:brands,id'],
            'price_min' => ['nullable', 'numeric', 'min:0'],
            'price_max' => ['nullable', 'numeric', 'min:0'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:product_tags,id'],
            'in_stock' => ['required', 'boolean'],
            'on_sale' => ['required', 'boolean'],
            'option_values' => ['nullable', 'array'],
            'option_values.*' => ['integer', 'exists:product_option_values,id'],
            'attributes' => ['nullable', 'array'],
            'attributes.*' => ['array'],
            'attributes.*.*' => ['string', 'max:255'],
            'sort' => ['required', Rule::in(['recent', 'price_asc', 'price_desc', 'name', 'featured', 'offers'])],
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use App\Models\ProductAttribute;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateProductAttributeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('gestionar atributos');
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug') ?: $this->input('name');
        $options = collect(preg_split('/\r\n|\r|\n/', (string) $this->input('options_text')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();

        $this->merge([
            'slug' => Str::slug((string) $slug),
            'is_required' => $this->boolean('is_required'),
            'is_filterable' => $this->boolean('is_filterable'),
            'is_visible' => $this->boolean('is_visible'),
            'is_active' => $this->boolean('is_active'),
            'options' => $options ?: null,
        ]);
    }

    public function rules(): array
    {
        $attributeId = $this->route('attribute')?->id;

        return [
            'product_attribute_group_id' => ['required', 'exists:product_attribute_groups,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('product_attributes', 'slug')
                    ->ignore($attributeId)
                    ->where(fn ($query) => $query->where('product_attribute_group_id', $this->integer('product_attribute_group_id'))),
            ],
            'type' => ['required', Rule::in(ProductAttribute::types())],
            'options' => ['nullable', 'array'],
            'options.*' => ['string', 'max:255'],
            'unit' => ['nullable', 'string', 'max:50'],
            'is_required' => ['required', 'boolean'],
            'is_filterable' => ['required', 'boolean'],
            'is_visible' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateProductOptionValueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('gestionar productos');
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug') ?: $this->input('name');

        $this->merge([
            'slug' => Str::slug((string) $slug),
        ]);
    }

    public function rules(): array
    {
        $valueId = $this->route('productOptionValue')->id;

        return [
            'product_option_group_id' => ['required', 'exists:product_option_groups,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('product_option_values', 'slug')
                    ->ignore($valueId)
                    ->where(fn ($query) => $query->where('product_option_group_id', $this->integer('product_option_group_id'))),
            ],
            'color_hex' => ['nullable', 'string', 'max:20'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}

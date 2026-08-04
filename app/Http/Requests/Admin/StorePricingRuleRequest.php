<?php

namespace App\Http\Requests\Admin;

use App\Models\PricingRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePricingRuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('gestionar productos');
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'sort_order' => $this->filled('sort_order') ? (int) $this->input('sort_order') : 0,
            'max_cost' => $this->filled('max_cost') ? $this->input('max_cost') : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'min_cost' => ['required', 'numeric', 'min:0'],
            'max_cost' => ['nullable', 'numeric', 'gt:min_cost'],
            'profit_type' => ['required', Rule::in([PricingRule::TYPE_PERCENT, PricingRule::TYPE_FIXED])],
            'profit_value' => ['required', 'numeric', 'gt:0'],
            'round_to' => ['required', Rule::in([
                PricingRule::ROUND_NONE,
                PricingRule::ROUND_HALF,
                PricingRule::ROUND_ONE,
                PricingRule::ROUND_FIVE,
                PricingRule::ROUND_TEN,
            ])],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}

<?php

namespace App\Services;

use App\Models\PricingRule;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Collection;

class PricingRuleService
{
    public function activeRules(): Collection
    {
        return PricingRule::query()->active()->ordered()->get();
    }

    public function resolveRule(?float $cost): ?PricingRule
    {
        if ($cost === null) {
            return null;
        }

        return PricingRule::query()
            ->active()
            ->ordered()
            ->where('min_cost', '<=', $cost)
            ->where(function ($query) use ($cost) {
                $query->whereNull('max_cost')->orWhere('max_cost', '>=', $cost);
            })
            ->first();
    }

    public function calculate(?float $cost, ?PricingRule $rule): array
    {
        if ($cost === null || ! $rule) {
            return [
                'rule' => null,
                'profit_amount' => null,
                'profit_percentage' => null,
                'calculated_price' => null,
                'rounded_price' => null,
            ];
        }

        $profitAmount = $rule->profit_type === PricingRule::TYPE_PERCENT
            ? $cost * ((float) $rule->profit_value / 100)
            : (float) $rule->profit_value;

        $basePrice = $cost + $profitAmount;
        $roundedPrice = $this->applyRounding($basePrice, $rule->round_to);

        return [
            'rule' => $rule,
            'profit_amount' => round($profitAmount, 2),
            'profit_percentage' => $cost > 0 ? round(($profitAmount / $cost) * 100, 2) : 0.0,
            'calculated_price' => round($basePrice, 2),
            'rounded_price' => round($roundedPrice, 2),
        ];
    }

    public function applyToProduct(Product $product, bool $force = false): Product
    {
        $cost = $product->effective_cost;
        $pricing = $this->calculate($cost, $this->resolveRule($cost));

        $product->forceFill([
            'profit_percentage' => $pricing['profit_percentage'],
            'calculated_price' => $pricing['rounded_price'],
        ]);

        if ($force || ! $product->manual_price_override) {
            if ($pricing['rounded_price'] !== null) {
                $product->price = $pricing['rounded_price'];
            }
        }

        return $product;
    }

    public function applyToVariant(ProductVariant $variant, bool $force = false): ProductVariant
    {
        $cost = $variant->cost_price !== null ? (float) $variant->cost_price : null;
        $pricing = $this->calculate($cost, $this->resolveRule($cost));

        $variant->forceFill([
            'profit_percentage' => $pricing['profit_percentage'],
            'calculated_price' => $pricing['rounded_price'],
        ]);

        if ($force || ! $variant->manual_price_override) {
            if ($pricing['rounded_price'] !== null) {
                $variant->price = $pricing['rounded_price'];
            }
        }

        return $variant;
    }

    private function applyRounding(float $amount, string $roundTo): float
    {
        return match ($roundTo) {
            PricingRule::ROUND_HALF => ceil($amount / 0.5) * 0.5,
            PricingRule::ROUND_ONE => ceil($amount / 1) * 1,
            PricingRule::ROUND_FIVE => ceil($amount / 5) * 5,
            PricingRule::ROUND_TEN => ceil($amount / 10) * 10,
            default => $amount,
        };
    }
}

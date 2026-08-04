<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeGroup;
use Illuminate\Validation\ValidationException;

class ProductAttributeService
{
    public function groupsForCategory(?int $categoryId)
    {
        if (! $categoryId) {
            return collect();
        }

        return ProductAttributeGroup::query()
            ->where('category_id', $categoryId)
            ->where('is_active', true)
            ->with(['attributes' => fn ($query) => $query->where('is_active', true)->ordered()])
            ->ordered()
            ->get();
    }

    public function syncProductValues(Product $product, array $submittedValues = []): void
    {
        $groups = $this->groupsForCategory($product->category_id);
        $attributes = $groups->flatMap->attributes->keyBy('id');

        foreach ($attributes as $attribute) {
            $rawValue = $submittedValues[$attribute->id] ?? null;
            $value = $this->normalizeValue($attribute, $rawValue);

            if ($attribute->is_required && blank($value) && $attribute->type !== ProductAttribute::TYPE_BOOLEAN) {
                throw ValidationException::withMessages([
                    "attribute_values.{$attribute->id}" => "El atributo {$attribute->name} es obligatorio.",
                ]);
            }

            if ($attribute->type !== ProductAttribute::TYPE_BOOLEAN && blank($value)) {
                $product->attributeValues()
                    ->where('product_attribute_id', $attribute->id)
                    ->delete();

                continue;
            }

            $product->attributeValues()->updateOrCreate([
                'product_attribute_id' => $attribute->id,
            ], [
                'value' => $value,
            ]);
        }

        $product->attributeValues()
            ->whereNotIn('product_attribute_id', $attributes->keys())
            ->delete();
    }

    private function normalizeValue(ProductAttribute $attribute, mixed $rawValue): ?string
    {
        return match ($attribute->type) {
            ProductAttribute::TYPE_BOOLEAN => $rawValue ? '1' : '0',
            ProductAttribute::TYPE_SELECT => $this->normalizeSelect($attribute, $rawValue),
            default => filled($rawValue) ? trim((string) $rawValue) : null,
        };
    }

    private function normalizeSelect(ProductAttribute $attribute, mixed $rawValue): ?string
    {
        $value = filled($rawValue) ? trim((string) $rawValue) : null;

        if ($value === null) {
            return null;
        }

        $options = collect($attribute->options ?? []);

        if (! $options->contains($value)) {
            throw ValidationException::withMessages([
                "attribute_values.{$attribute->id}" => "Seleccion invalida para {$attribute->name}.",
            ]);
        }

        return $value;
    }
}

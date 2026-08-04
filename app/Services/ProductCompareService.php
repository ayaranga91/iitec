<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class ProductCompareService
{
    private const SESSION_KEY = 'product_compare_ids';

    private const MAX_ITEMS = 4;

    private ?array $resolvedIds = null;

    private ?Collection $resolvedProducts = null;

    private ?array $summaryData = null;

    public function ids(): array
    {
        if ($this->resolvedIds !== null) {
            return $this->resolvedIds;
        }

        return $this->resolvedIds = array_values(array_unique(array_map('intval', (array) Session::get(self::SESSION_KEY, []))));
    }

    public function count(): int
    {
        return count($this->ids());
    }

    public function has(Product|int $product): bool
    {
        $productId = $product instanceof Product ? $product->id : (int) $product;

        return in_array($productId, $this->ids(), true);
    }

    public function add(Product $product): void
    {
        $ids = $this->ids();

        if (in_array($product->id, $ids, true)) {
            throw ValidationException::withMessages([
                'compare' => 'Ese producto ya esta en el comparador.',
            ]);
        }

        if (count($ids) >= self::MAX_ITEMS) {
            throw ValidationException::withMessages([
                'compare' => 'Solo puedes comparar hasta 4 productos a la vez.',
            ]);
        }

        $ids[] = $product->id;

        Session::put(self::SESSION_KEY, $ids);
        $this->flushMemoizedState();
    }

    public function remove(Product|int $product): void
    {
        $productId = $product instanceof Product ? $product->id : (int) $product;

        Session::put(
            self::SESSION_KEY,
            array_values(array_filter($this->ids(), fn (int $id) => $id !== $productId))
        );
        $this->flushMemoizedState();
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
        $this->flushMemoizedState();
    }

    public function products(): Collection
    {
        if ($this->resolvedProducts !== null) {
            return $this->resolvedProducts;
        }

        $ids = $this->ids();

        if ($ids === []) {
            return $this->resolvedProducts = collect();
        }

        $products = Product::query()
            ->with([
                'brand',
                'category',
                'images',
                'attributeValues.attribute.group',
                'variants.optionValues.group',
            ])
            ->withCount('variants')
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        return $this->resolvedProducts = collect($ids)
            ->map(fn (int $id) => $products->get($id))
            ->filter()
            ->values();
    }

    public function visibleAttributes(Collection $products): Collection
    {
        return $products
            ->flatMap(function (Product $product) {
                return $product->attributeValues
                    ->filter(fn ($value) => $value->attribute?->is_visible && filled($value->value))
                    ->map(function ($value) {
                        return [
                            'attribute_id' => $value->product_attribute_id,
                            'group_name' => $value->attribute?->group?->name ?? 'Especificaciones',
                            'attribute_name' => $value->attribute?->name ?? 'Atributo',
                        ];
                    });
            })
            ->unique('attribute_id')
            ->sortBy(fn (array $attribute) => [$attribute['group_name'], $attribute['attribute_name']])
            ->groupBy('group_name')
            ->map(fn (Collection $group) => $group->values())
            ->sortKeys()
            ->collect();
    }

    public function summary(): array
    {
        if ($this->summaryData !== null) {
            return $this->summaryData;
        }

        $ids = $this->ids();

        if ($ids === []) {
            return $this->summaryData = [
                'count' => 0,
                'ids' => [],
                'names' => [],
                'hasItems' => false,
                'maxItems' => self::MAX_ITEMS,
            ];
        }

        $products = $this->products();

        return $this->summaryData = [
            'count' => $products->count(),
            'ids' => $products->pluck('id')->map(fn ($id) => (int) $id)->all(),
            'names' => $products->pluck('name')->all(),
            'hasItems' => $products->isNotEmpty(),
            'maxItems' => self::MAX_ITEMS,
        ];
    }

    private function flushMemoizedState(): void
    {
        $this->resolvedIds = null;
        $this->resolvedProducts = null;
        $this->summaryData = null;
    }
}

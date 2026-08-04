<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductTag;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class ProductPricingService
{
    public function __construct(
        private readonly PricingRuleService $pricingRuleService,
    ) {
    }

    public function productQuery(array $filters = []): Builder
    {
        return Product::query()
            ->with(['category', 'brand', 'images', 'tags', 'variants'])
            ->when(! empty($filters['category_id']), fn ($query) => $query->where('category_id', (int) $filters['category_id']))
            ->when(! empty($filters['brand_id']), fn ($query) => $query->where('brand_id', (int) $filters['brand_id']))
            ->when(! empty($filters['tag_id']), fn ($query) => $query->whereHas('tags', fn ($tagQuery) => $tagQuery->whereKey((int) $filters['tag_id'])))
            ->when(($filters['manual_only'] ?? false) === true, fn ($query) => $query->where('manual_price_override', false));
    }

    public function preview(array $filters = []): Collection
    {
        $products = $this->productQuery($filters)
            ->ordered()
            ->get();

        return $products->map(function (Product $product) use ($filters) {
            $productPreview = $this->buildProductPreview($product);
            $variantPreviews = ($filters['include_variants'] ?? false)
                ? $product->variants->map(fn ($variant) => $this->buildVariantPreview($variant))->values()
                : collect();

            return [
                'product' => $product,
                'product_preview' => $productPreview,
                'variant_previews' => $variantPreviews,
            ];
        });
    }

    public function apply(array $filters = []): int
    {
        $count = 0;
        $products = $this->productQuery($filters)->get();

        foreach ($products as $product) {
            $this->pricingRuleService->applyToProduct($product, $filters['force'] ?? false);
            $product->save();
            $count++;

            if (($filters['include_variants'] ?? false) === true) {
                foreach ($product->variants as $variant) {
                    if (($filters['manual_only'] ?? false) === true && $variant->manual_price_override) {
                        continue;
                    }

                    $this->pricingRuleService->applyToVariant($variant, $filters['force'] ?? false);
                    $variant->save();
                    $count++;
                }
            }
        }

        return $count;
    }

    public function adminOptions(): array
    {
        return [
            'categories' => Category::query()->ordered()->get(['id', 'name']),
            'brands' => Brand::query()->ordered()->get(['id', 'name']),
            'tags' => ProductTag::query()->ordered()->get(['id', 'name']),
        ];
    }

    public function exportRows(EloquentCollection $products): array
    {
        return $products->map(function (Product $product) {
            return [
                'SKU' => $product->sku,
                'Nombre' => $product->name,
                'Categoria' => $product->category?->name,
                'Marca' => $product->brand?->name,
                'Costo proveedor' => $product->supplier_cost,
                'Precio actual' => $product->price,
                'Stock' => $product->stock,
                'Proveedor' => $product->supplier_name,
                'Telefono proveedor' => $product->supplier_phone,
                'URL proveedor' => $product->supplier_product_url,
                'Utilidad manual' => $product->profit_percentage,
                'Precio manual' => $product->manual_price_override ? $product->price : '',
                'Estado' => $product->is_active ? 'activo' : 'inactivo',
            ];
        })->all();
    }

    public function buildProductPreview(Product $product): array
    {
        $before = (float) $product->price;
        $rule = $this->pricingRuleService->resolveRule($product->effective_cost);
        $pricing = $this->pricingRuleService->calculate($product->effective_cost, $rule);

        return [
            'cost' => $product->effective_cost,
            'old_price' => $before,
            'new_price' => $pricing['rounded_price'],
            'profit_amount' => $pricing['profit_amount'],
            'profit_percentage' => $pricing['profit_percentage'],
            'rule_name' => $rule?->name,
            'is_manual' => $product->manual_price_override,
        ];
    }

    public function buildVariantPreview($variant): array
    {
        $before = (float) $variant->price;
        $cost = $variant->cost_price !== null ? (float) $variant->cost_price : null;
        $rule = $this->pricingRuleService->resolveRule($cost);
        $pricing = $this->pricingRuleService->calculate($cost, $rule);

        return [
            'variant' => $variant,
            'cost' => $cost,
            'old_price' => $before,
            'new_price' => $pricing['rounded_price'],
            'profit_amount' => $pricing['profit_amount'],
            'profit_percentage' => $pricing['profit_percentage'],
            'rule_name' => $rule?->name,
            'is_manual' => $variant->manual_price_override,
        ];
    }
}

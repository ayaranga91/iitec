<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductOptionValue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class CatalogFilterService
{
    public function publicQuery(): Builder
    {
        return Product::query()
            ->with([
                'category',
                'brand',
                'images',
                'tags',
            ])
            ->withCount('variants')
            ->where('is_active', true);
    }

    public function apply(Builder $query, array $filters): Builder
    {
        $priceExpression = $this->priceExpression();

        $query
            ->when(! empty($filters['category']), fn (Builder $builder) => $builder->where('category_id', (int) $filters['category']))
            ->when(! empty($filters['brand']), fn (Builder $builder) => $builder->where('brand_id', (int) $filters['brand']))
            ->when(! empty($filters['tags']), fn (Builder $builder) => $builder->whereHas('tags', fn (Builder $tagQuery) => $tagQuery->whereIn('product_tags.id', $filters['tags'])))
            ->when(($filters['price_min'] ?? null) !== null, function (Builder $builder) use ($filters, $priceExpression) {
                $builder->whereRaw("{$priceExpression} >= ?", [(float) $filters['price_min']]);
            })
            ->when(($filters['price_max'] ?? null) !== null, function (Builder $builder) use ($filters, $priceExpression) {
                $builder->whereRaw("{$priceExpression} <= ?", [(float) $filters['price_max']]);
            })
            ->when(! empty($filters['in_stock']), fn (Builder $builder) => $builder->whereRaw($this->stockExpression().' > 0'))
            ->when(! empty($filters['on_sale']), function (Builder $builder) {
                $builder->where(function (Builder $saleQuery) {
                    $saleQuery
                        ->whereNotNull('offer_price')
                        ->orWhereHas('variants', fn (Builder $variantQuery) => $variantQuery->where('status', true)->whereNotNull('sale_price'));
                });
            });

        foreach ((array) ($filters['attributes'] ?? []) as $attributeId => $values) {
            $query->whereHas('attributeValues', function (Builder $attributeQuery) use ($attributeId, $values) {
                $attributeQuery
                    ->where('product_attribute_id', (int) $attributeId)
                    ->whereIn('value', $values);
            });
        }

        if (! empty($filters['option_values'])) {
            $optionValueIds = array_map('intval', $filters['option_values']);

            $query->whereHas('variants', function (Builder $variantQuery) use ($optionValueIds) {
                $variantQuery->where('status', true);

                foreach ($optionValueIds as $optionValueId) {
                    $variantQuery->whereHas('optionValues', fn (Builder $optionQuery) => $optionQuery->where('product_option_values.id', $optionValueId));
                }
            });
        }

        return $this->applySort($query, (string) ($filters['sort'] ?? 'recent'));
    }

    public function collectFilterData(Builder $scopeQuery): array
    {
        $products = (clone $scopeQuery)
            ->with([
                'category:id,name,slug',
                'brand:id,name,slug',
                'tags:id,name,slug,color',
                'attributeValues.attribute:id,product_attribute_group_id,name,slug,type,is_filterable,is_active',
                'variants' => fn ($query) => $query->where('status', true)->with([
                    'optionValues.group:id,name,slug,sort_order',
                ]),
            ])
            ->get();

        $categories = $products->pluck('category')
            ->filter()
            ->unique('id')
            ->sortBy('name')
            ->values()
            ->map(fn ($category) => [
                'id' => $category->id,
                'name' => $category->name,
            ])->all();

        $brands = $products->pluck('brand')
            ->filter()
            ->unique('id')
            ->sortBy('name')
            ->values()
            ->map(fn ($brand) => [
                'id' => $brand->id,
                'name' => $brand->name,
            ])->all();

        $tags = $products->flatMap->tags
            ->unique('id')
            ->sortBy('name')
            ->values()
            ->map(fn ($tag) => [
                'id' => $tag->id,
                'name' => $tag->name,
                'color' => $tag->color,
            ])->all();

        $attributes = $products->flatMap->attributeValues
            ->filter(fn ($attributeValue) => $attributeValue->attribute?->is_filterable && $attributeValue->attribute?->is_active)
            ->groupBy('product_attribute_id')
            ->map(function (Collection $values) {
                $attribute = $values->first()->attribute;

                return [
                    'id' => $attribute->id,
                    'name' => $attribute->name,
                    'type' => $attribute->type,
                    'values' => $values->pluck('value')
                        ->filter()
                        ->unique()
                        ->sort()
                        ->values()
                        ->map(fn ($value) => [
                            'value' => (string) $value,
                            'label' => $attribute->type === ProductAttribute::TYPE_BOOLEAN
                                ? ((string) $value === '1' ? 'Si' : 'No')
                                : (string) $value,
                        ])->all(),
                ];
            })
            ->sortBy('name')
            ->values()
            ->all();

        $variantOptions = $products->flatMap->variants
            ->flatMap->optionValues
            ->groupBy('product_option_group_id')
            ->map(function (Collection $values) {
                $group = $values->first()->group;

                return [
                    'id' => $group->id,
                    'name' => $group->name,
                    'slug' => $group->slug,
                    'values' => $values
                        ->unique('id')
                        ->sortBy(fn ($value) => [$value->sort_order, $value->name])
                        ->values()
                        ->map(fn (ProductOptionValue $value) => [
                            'id' => $value->id,
                            'name' => $value->name,
                            'color_hex' => $value->color_hex,
                        ])->all(),
                ];
            })
            ->sortBy('name')
            ->values()
            ->all();

        return [
            'categories' => $categories,
            'brands' => $brands,
            'tags' => $tags,
            'attributes' => $attributes,
            'variantOptions' => $variantOptions,
            'sortOptions' => $this->sortOptions(),
        ];
    }

    public function activeFilters(array $filters, array $filterData): array
    {
        $chips = [];

        $maps = [
            'categories' => collect($filterData['categories'])->keyBy('id'),
            'brands' => collect($filterData['brands'])->keyBy('id'),
            'tags' => collect($filterData['tags'])->keyBy('id'),
            'variantOptions' => collect($filterData['variantOptions'])->flatMap(fn ($group) => collect($group['values'])->keyBy('id'))->keyBy('id'),
        ];

        if (! empty($filters['category']) && $maps['categories']->has((int) $filters['category'])) {
            $chips[] = 'Categoria: '.$maps['categories'][(int) $filters['category']]['name'];
        }

        if (! empty($filters['brand']) && $maps['brands']->has((int) $filters['brand'])) {
            $chips[] = 'Marca: '.$maps['brands'][(int) $filters['brand']]['name'];
        }

        if (($filters['price_min'] ?? null) !== null) {
            $chips[] = 'Desde S/ '.number_format((float) $filters['price_min'], 2);
        }

        if (($filters['price_max'] ?? null) !== null) {
            $chips[] = 'Hasta S/ '.number_format((float) $filters['price_max'], 2);
        }

        if (! empty($filters['in_stock'])) {
            $chips[] = 'En stock';
        }

        if (! empty($filters['on_sale'])) {
            $chips[] = 'En oferta';
        }

        foreach ((array) ($filters['tags'] ?? []) as $tagId) {
            if ($maps['tags']->has((int) $tagId)) {
                $chips[] = 'Etiqueta: '.$maps['tags'][(int) $tagId]['name'];
            }
        }

        foreach ((array) ($filters['option_values'] ?? []) as $optionValueId) {
            $option = collect($filterData['variantOptions'])
                ->flatMap(fn ($group) => $group['values'])
                ->firstWhere('id', (int) $optionValueId);

            if ($option) {
                $chips[] = 'Variante: '.$option['name'];
            }
        }

        foreach ((array) ($filters['attributes'] ?? []) as $attributeId => $values) {
            $attribute = collect($filterData['attributes'])->firstWhere('id', (int) $attributeId);

            if (! $attribute) {
                continue;
            }

            foreach ($values as $value) {
                $label = collect($attribute['values'])->firstWhere('value', (string) $value)['label'] ?? $value;
                $chips[] = $attribute['name'].': '.$label;
            }
        }

        if (($filters['sort'] ?? 'recent') !== 'recent') {
            $sortLabel = collect($this->sortOptions())->firstWhere('value', $filters['sort'])['label'] ?? null;
            if ($sortLabel) {
                $chips[] = 'Orden: '.$sortLabel;
            }
        }

        return $chips;
    }

    public function sortOptions(): array
    {
        return [
            ['value' => 'recent', 'label' => 'Recientes'],
            ['value' => 'price_asc', 'label' => 'Precio menor'],
            ['value' => 'price_desc', 'label' => 'Precio mayor'],
            ['value' => 'name', 'label' => 'Nombre'],
            ['value' => 'featured', 'label' => 'Destacados'],
            ['value' => 'offers', 'label' => 'Ofertas'],
        ];
    }

    public function categoryScopeIds(Category $category): array
    {
        $pendingIds = [$category->id];
        $allIds = [];

        while ($pendingIds !== []) {
            $currentId = array_shift($pendingIds);

            if (in_array($currentId, $allIds, true)) {
                continue;
            }

            $allIds[] = $currentId;

            $children = Category::query()
                ->where('parent_id', $currentId)
                ->pluck('id')
                ->all();

            $pendingIds = array_merge($pendingIds, $children);
        }

        return $allIds;
    }

    private function applySort(Builder $query, string $sort): Builder
    {
        $priceExpression = $this->priceExpression();

        return match ($sort) {
            'price_asc' => $query->orderByRaw("{$priceExpression} asc")->latest('products.id'),
            'price_desc' => $query->orderByRaw("{$priceExpression} desc")->latest('products.id'),
            'name' => $query->orderBy('products.name'),
            'featured' => $query->orderByDesc('products.is_featured')->latest('products.id'),
            'offers' => $query
                ->orderByRaw("(case when products.offer_price is not null or exists(select 1 from product_variants where product_variants.product_id = products.id and product_variants.status = 1 and product_variants.sale_price is not null) then 1 else 0 end) desc")
                ->latest('products.id'),
            default => $query->latest('products.published_at')->latest('products.id'),
        };
    }

    private function priceExpression(): string
    {
        return "COALESCE((select min(coalesce(product_variants.sale_price, product_variants.price)) from product_variants where product_variants.product_id = products.id and product_variants.status = 1), COALESCE(products.offer_price, products.price))";
    }

    private function stockExpression(): string
    {
        return "COALESCE((select sum(product_variants.stock) from product_variants where product_variants.product_id = products.id and product_variants.status = 1), products.stock)";
    }
}

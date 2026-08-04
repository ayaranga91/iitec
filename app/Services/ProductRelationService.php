<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductRelation;
use Illuminate\Support\Collection;

class ProductRelationService
{
    public function sync(Product $product, array $relations): void
    {
        $payload = collect($relations)
            ->map(function (array $relation) use ($product) {
                return [
                    'product_id' => $product->id,
                    'related_product_id' => (int) ($relation['related_product_id'] ?? 0),
                    'relation_type' => (string) ($relation['relation_type'] ?? ProductRelation::TYPE_RELATED),
                    'sort_order' => (int) ($relation['sort_order'] ?? 0),
                ];
            })
            ->filter(function (array $relation) use ($product) {
                return $relation['related_product_id'] > 0
                    && $relation['related_product_id'] !== $product->id
                    && in_array($relation['relation_type'], ProductRelation::types(), true);
            })
            ->unique(fn (array $relation) => implode(':', [
                $relation['related_product_id'],
                $relation['relation_type'],
            ]))
            ->values();

        $validProductIds = Product::query()
            ->whereIn('id', $payload->pluck('related_product_id'))
            ->pluck('id')
            ->all();

        $product->manualRelations()->delete();

        $payload
            ->filter(fn (array $relation) => in_array($relation['related_product_id'], $validProductIds, true))
            ->each(fn (array $relation) => $product->manualRelations()->create($relation));
    }

    public function adminCatalog(?Product $product = null): Collection
    {
        return Product::query()
            ->select(['id', 'name', 'sku', 'slug', 'brand_id', 'category_id'])
            ->with(['brand:id,name', 'category:id,name'])
            ->when($product, fn ($query) => $query->whereKeyNot($product->id))
            ->ordered()
            ->get()
            ->map(fn (Product $item) => [
                'id' => $item->id,
                'name' => $item->name,
                'sku' => $item->sku,
                'slug' => $item->slug,
                'brand' => $item->brand?->name,
                'category' => $item->category?->name,
            ]);
    }

    public function manualSections(Product $product, int $limit = 8): Collection
    {
        $product->loadMissing([
            'manualRelations.relatedProduct.category',
            'manualRelations.relatedProduct.brand',
            'manualRelations.relatedProduct.images',
            'manualRelations.relatedProduct.variants',
        ]);

        if ($product->manualRelations->isEmpty()) {
            return collect();
        }

        $grouped = $product->manualRelations
            ->groupBy(fn (ProductRelation $relation) => $this->sectionKeyForType($relation->relation_type));

        return collect($this->sectionMap())
            ->map(function (array $section, string $sectionKey) use ($grouped, $limit) {
                $products = $grouped->get($sectionKey, collect())
                    ->map(fn (ProductRelation $relation) => $relation->relatedProduct)
                    ->filter(fn (?Product $item) => $item?->is_active)
                    ->unique('id')
                    ->take($limit)
                    ->values();

                if ($products->isEmpty()) {
                    return null;
                }

                return [
                    'key' => $sectionKey,
                    'title' => $section['title'],
                    'subtitle' => $section['subtitle'],
                    'products' => $products,
                ];
            })
            ->filter()
            ->values();
    }

    public function automaticSections(Product $product, int $limit = 8): Collection
    {
        $product->loadMissing([
            'brand',
            'category',
            'tags',
            'attributeValues',
        ]);

        $candidates = $this->candidateProducts($product)
            ->map(function (Product $candidate) use ($product) {
                $score = 0;
                $sharedTags = $product->tags->pluck('id')->intersect($candidate->tags->pluck('id'))->count();
                $sourceAttributes = $product->attributeValues
                    ->filter(fn ($value) => filled($value->value))
                    ->mapWithKeys(fn ($value) => [$value->product_attribute_id => mb_strtolower((string) $value->value)]);
                $candidateAttributes = $candidate->attributeValues
                    ->filter(fn ($value) => filled($value->value))
                    ->mapWithKeys(fn ($value) => [$value->product_attribute_id => mb_strtolower((string) $value->value)]);
                $sharedAttributes = $sourceAttributes
                    ->intersectAssoc($candidateAttributes)
                    ->count();

                if ($candidate->category_id === $product->category_id) {
                    $score += 40;
                }

                if ($candidate->brand_id && $candidate->brand_id === $product->brand_id) {
                    $score += 20;
                }

                $score += $sharedTags * 12;
                $score += $sharedAttributes * 10;

                $basePrice = max((float) $product->current_price, 1);
                $candidatePrice = (float) $candidate->current_price;
                $differenceRatio = abs($candidatePrice - $basePrice) / $basePrice;

                if ($differenceRatio <= 0.10) {
                    $score += 15;
                } elseif ($differenceRatio <= 0.20) {
                    $score += 10;
                } elseif ($differenceRatio <= 0.35) {
                    $score += 5;
                }

                return [
                    'product' => $candidate,
                    'score' => $score,
                    'shared_tags' => $sharedTags,
                    'shared_attributes' => $sharedAttributes,
                    'price' => $candidatePrice,
                ];
            })
            ->filter(fn (array $item) => $item['score'] > 0)
            ->sortByDesc(fn (array $item) => [$item['score'], $item['product']->updated_at?->timestamp ?? 0])
            ->values();

        $used = collect();
        $sections = collect();

        foreach ($this->sectionMap() as $sectionKey => $section) {
            $selected = $candidates
                ->filter(function (array $item) use ($sectionKey, $product, $used) {
                    if ($used->contains($item['product']->id)) {
                        return false;
                    }

                    return match ($sectionKey) {
                        'accessories' => $item['price'] <= (float) $product->current_price
                            && ($item['shared_tags'] > 0 || $item['product']->brand_id === $product->brand_id),
                        'frequently_bought' => $item['shared_tags'] > 0 || $item['shared_attributes'] > 0,
                        'complements' => $item['price'] >= ((float) $product->current_price * 0.85),
                        default => true,
                    };
                })
                ->take($limit)
                ->values();

            if ($selected->isEmpty()) {
                continue;
            }

            $used = $used->merge($selected->pluck('product.id'))->unique()->values();
            $sections->push([
                'key' => $sectionKey,
                'title' => $section['title'],
                'subtitle' => $section['subtitle'],
                'products' => $selected->pluck('product')->values(),
            ]);
        }

        return $sections;
    }

    public function sectionsForProduct(Product $product, int $limit = 8): Collection
    {
        $manualSections = $this->manualSections($product, $limit);

        if ($manualSections->isNotEmpty()) {
            return $manualSections;
        }

        return $this->automaticSections($product, $limit);
    }

    private function candidateProducts(Product $product): Collection
    {
        $tagIds = $product->tags->pluck('id')->all();
        $attributeValues = $product->attributeValues
            ->filter(fn ($value) => filled($value->value))
            ->mapWithKeys(fn ($value) => [$value->product_attribute_id => $value->value]);

        $minPrice = max(0, (float) $product->current_price * 0.65);
        $maxPrice = max((float) $product->current_price * 1.35, (float) $product->current_price + 1);

        return Product::query()
            ->with([
                'brand',
                'category',
                'images',
                'variants',
                'tags',
                'attributeValues',
            ])
            ->whereKeyNot($product->id)
            ->where('is_active', true)
            ->where(function ($query) use ($product, $tagIds, $attributeValues, $minPrice, $maxPrice) {
                if ($product->category_id) {
                    $query->orWhere('category_id', $product->category_id);
                }

                if ($product->brand_id) {
                    $query->orWhere('brand_id', $product->brand_id);
                }

                if ($tagIds !== []) {
                    $query->orWhereHas('tags', fn ($builder) => $builder->whereIn('product_tags.id', $tagIds));
                }

                if ($attributeValues->isNotEmpty()) {
                    $query->orWhereHas('attributeValues', function ($builder) use ($attributeValues) {
                        $builder->where(function ($attributeQuery) use ($attributeValues) {
                            foreach ($attributeValues as $attributeId => $value) {
                                $attributeQuery->orWhere(function ($match) use ($attributeId, $value) {
                                    $match
                                        ->where('product_attribute_id', $attributeId)
                                        ->where('value', $value);
                                });
                            }
                        });
                    });
                }

                $query->orWhereBetween('price', [$minPrice, $maxPrice]);
            })
            ->ordered()
            ->limit(48)
            ->get();
    }

    private function sectionMap(): array
    {
        return [
            'related' => [
                'title' => 'Productos relacionados',
                'subtitle' => 'Sugerencias compatibles con la misma linea comercial del producto.',
            ],
            'accessories' => [
                'title' => 'Accesorios compatibles',
                'subtitle' => 'Complementos utiles para aprovechar mejor tu compra.',
            ],
            'frequently_bought' => [
                'title' => 'Los clientes tambien compraron',
                'subtitle' => 'Combinaciones frecuentes detectadas por afinidad comercial.',
            ],
            'complements' => [
                'title' => 'Complementa tu compra',
                'subtitle' => 'Opciones cercanas por valor, marca o prestaciones similares.',
            ],
        ];
    }

    private function sectionKeyForType(string $type): string
    {
        return match ($type) {
            ProductRelation::TYPE_ACCESSORY => 'accessories',
            ProductRelation::TYPE_FREQUENTLY_BOUGHT => 'frequently_bought',
            ProductRelation::TYPE_UPSELL,
            ProductRelation::TYPE_CROSS_SELL => 'complements',
            ProductRelation::TYPE_REPLACEMENT,
            ProductRelation::TYPE_RELATED => 'related',
            default => 'related',
        };
    }
}

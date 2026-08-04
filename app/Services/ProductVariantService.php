<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductOptionGroup;
use App\Models\ProductOptionValue;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class ProductVariantService
{
    public function __construct(
        private readonly InventoryService $inventoryService,
        private readonly PricingRuleService $pricingRuleService,
    ) {
    }

    public function optionGroupsForAdmin(): Collection
    {
        return ProductOptionGroup::query()
            ->with('values')
            ->ordered()
            ->get();
    }

    public function sync(Product $product, array $submittedVariants, Request $request): void
    {
        $existingVariants = $product->variants()->get()->keyBy('id');
        $keptVariantIds = [];

        foreach ($submittedVariants as $index => $variantData) {
            $variantId = isset($variantData['id']) ? (int) $variantData['id'] : null;
            $remove = (bool) ($variantData['remove'] ?? false);

            if ($remove && $variantId && $existingVariants->has($variantId)) {
                $this->deleteVariantImage($existingVariants[$variantId]->image);
                $existingVariants[$variantId]->delete();
                continue;
            }

            if ($remove) {
                continue;
            }

            $payload = [
                'sku' => $variantData['sku'],
                'barcode' => $variantData['barcode'] ?: null,
                'price' => $variantData['price'],
                'sale_price' => $variantData['sale_price'] ?: null,
                'cost_price' => $variantData['cost_price'] ?: null,
                'profit_percentage' => $variantData['profit_percentage'] ?: null,
                'calculated_price' => $variantData['calculated_price'] ?: null,
                'manual_price_override' => (bool) ($variantData['manual_price_override'] ?? false),
                'stock' => $variantData['stock'],
                'weight' => $variantData['weight'] ?: null,
                'status' => (bool) $variantData['status'],
                'sort_order' => $variantData['sort_order'] ?? 0,
            ];

            if ($request->hasFile("variants.$index.image")) {
                $file = $request->file("variants.$index.image");

                if ($variantId && $existingVariants->has($variantId)) {
                    $this->deleteVariantImage($existingVariants[$variantId]->image);
                }

                $payload['image'] = $file->store('products/variants', 'public');
            }

            $variant = $variantId && $existingVariants->has($variantId)
                ? tap($existingVariants[$variantId])->update($payload)
                : $product->variants()->create($payload);

            $optionValueIds = collect($variantData['option_value_ids'] ?? [])
                ->map(fn ($value) => (int) $value)
                ->filter()
                ->values();

            $validOptionValueIds = ProductOptionValue::query()
                ->whereIn('id', $optionValueIds)
                ->pluck('id')
                ->all();

            $variant->optionValues()->sync($validOptionValueIds);
            $this->pricingRuleService->applyToVariant($variant);
            $variant->save();
            $keptVariantIds[] = $variant->id;
        }

        $variantsToDelete = $product->variants()
            ->when($keptVariantIds !== [], fn ($query) => $query->whereNotIn('id', $keptVariantIds))
            ->when($keptVariantIds === [], fn ($query) => $query)
            ->get();

        $variantsToDelete->each(function (ProductVariant $variant) use ($keptVariantIds) {
            if (in_array($variant->id, $keptVariantIds, true)) {
                return;
            }

            $this->deleteVariantImage($variant->image);
            $variant->delete();
        });

        $this->inventoryService->syncProductStockFromVariants($product->fresh('variants'));
    }

    public function selectorData(Product $product): array
    {
        $variants = $product->variants
            ->where('status', true)
            ->values();

        $optionGroups = $variants
            ->flatMap->optionValues
            ->groupBy(fn (ProductOptionValue $value) => $value->group->slug)
            ->map(function (Collection $values) {
                $group = $values->first()->group;

                return [
                    'name' => $group->name,
                    'slug' => $group->slug,
                    'values' => $values
                        ->unique('id')
                        ->sortBy(fn (ProductOptionValue $value) => [$value->sort_order, $value->name])
                        ->map(fn (ProductOptionValue $value) => [
                            'id' => $value->id,
                            'name' => $value->name,
                            'slug' => $value->slug,
                            'color_hex' => $value->color_hex,
                            'image' => $value->image ? asset('storage/'.$value->image) : null,
                        ])
                        ->values()
                        ->all(),
                ];
            })
            ->sortBy('name')
            ->values()
            ->all();

        $variantPayload = $variants->map(function (ProductVariant $variant) {
            return [
                'id' => $variant->id,
                'sku' => $variant->sku,
                'barcode' => $variant->barcode,
                'price' => (float) $variant->price,
                'current_price' => $variant->current_price,
                'formatted_price' => number_format($variant->current_price, 2),
                'formatted_original_price' => $variant->original_price ? number_format($variant->original_price, 2) : null,
                'stock' => (int) $variant->stock,
                'weight' => $variant->weight ? (float) $variant->weight : null,
                'status' => $variant->status,
                'image' => $variant->image ? asset('storage/'.$variant->image) : null,
                'summary' => $variant->option_summary,
                'options' => $variant->optionValues->mapWithKeys(fn (ProductOptionValue $value) => [
                    $value->group->slug => [
                        'id' => $value->id,
                        'slug' => $value->slug,
                        'name' => $value->name,
                    ],
                ])->all(),
            ];
        })->values()->all();

        return [
            'optionGroups' => $optionGroups,
            'variants' => $variantPayload,
        ];
    }

    private function deleteVariantImage(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}

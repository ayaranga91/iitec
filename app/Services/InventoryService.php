<?php

namespace App\Services;

use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;

class InventoryService
{
    public function record(Product $product, string $type, int $quantity, string $reason, ?User $user = null, ?int $targetStock = null, ?string $notes = null, array $meta = [], ?ProductVariant $variant = null): InventoryMovement
    {
        $stockModel = $variant ?? $product;
        $previousStock = (int) $stockModel->stock;

        $newStock = match ($type) {
            'entry' => $previousStock + $quantity,
            'exit' => max(0, $previousStock - $quantity),
            'adjustment' => max(0, (int) ($targetStock ?? $previousStock)),
            default => $previousStock,
        };

        $movementQuantity = $type === 'adjustment'
            ? abs($newStock - $previousStock)
            : $quantity;

        $movement = $product->inventoryMovements()->create([
            'user_id' => $user?->id,
            'type' => $type,
            'quantity' => $movementQuantity,
            'previous_stock' => $previousStock,
            'new_stock' => $newStock,
            'reason' => $reason,
            'notes' => $notes,
            'meta' => array_merge($meta, $variant ? [
                'product_variant_id' => $variant->id,
                'variant_sku' => $variant->sku,
                'variant_name' => $variant->option_summary,
            ] : []),
        ]);

        $stockModel->forceFill(['stock' => $newStock])->save();

        if ($variant) {
            $this->syncProductStockFromVariants($product->fresh(['variants']));
        }

        return $movement;
    }

    public function syncProductStockFromVariants(Product $product): void
    {
        $variants = $product->relationLoaded('variants') ? $product->variants : $product->variants()->get();

        if ($variants->isEmpty()) {
            return;
        }

        $product->forceFill([
            'stock' => (int) $variants->where('status', true)->sum('stock'),
        ])->save();
    }
}

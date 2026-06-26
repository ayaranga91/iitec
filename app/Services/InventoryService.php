<?php

namespace App\Services;

use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\User;

class InventoryService
{
    public function record(Product $product, string $type, int $quantity, string $reason, ?User $user = null, ?int $targetStock = null, ?string $notes = null, array $meta = []): InventoryMovement
    {
        $previousStock = (int) $product->stock;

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
            'meta' => $meta,
        ]);

        $product->forceFill(['stock' => $newStock])->save();

        return $movement;
    }
}

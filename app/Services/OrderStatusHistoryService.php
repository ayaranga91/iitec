<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;

class OrderStatusHistoryService
{
    public function record(
        Order $order,
        string $newStatus,
        ?string $previousStatus = null,
        ?User $user = null,
        ?string $note = null,
    ): void {
        $order->statusHistories()->create([
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'changed_by' => $user?->id,
            'note' => filled($note) ? trim($note) : null,
        ]);
    }
}

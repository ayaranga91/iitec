<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super_admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->can('gestionar pedidos') || $user->orders()->exists();
    }

    public function view(User $user, Order $order): bool
    {
        return $user->can('gestionar pedidos') || $order->user_id === $user->id;
    }

    public function update(User $user, Order $order): bool
    {
        return $user->can('gestionar pedidos');
    }
}

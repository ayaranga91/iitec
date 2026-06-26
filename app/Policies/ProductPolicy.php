<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super_admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->can('gestionar productos');
    }

    public function view(User $user, Product $product): bool
    {
        return $user->can('gestionar productos');
    }

    public function create(User $user): bool
    {
        return $user->can('gestionar productos');
    }

    public function update(User $user, Product $product): bool
    {
        return $user->can('gestionar productos');
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->can('gestionar productos');
    }
}

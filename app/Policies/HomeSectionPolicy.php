<?php

namespace App\Policies;

use App\Models\HomeSection;
use App\Models\User;

class HomeSectionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('gestionar configuracion');
    }

    public function view(User $user, HomeSection $homeSection): bool
    {
        return $user->can('gestionar configuracion');
    }

    public function create(User $user): bool
    {
        return $user->can('gestionar configuracion');
    }

    public function update(User $user, HomeSection $homeSection): bool
    {
        return $user->can('gestionar configuracion');
    }

    public function delete(User $user, HomeSection $homeSection): bool
    {
        return $user->can('gestionar configuracion');
    }
}

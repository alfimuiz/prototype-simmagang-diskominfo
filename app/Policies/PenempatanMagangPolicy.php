<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class PenempatanMagangPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::Admin->value);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Admin->value);
    }
}

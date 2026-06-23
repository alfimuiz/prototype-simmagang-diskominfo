<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Logbook;
use App\Models\User;

class LogbookPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([UserRole::Admin->value, UserRole::Mahasiswa->value]);
    }

    public function view(User $user, Logbook $logbook): bool
    {
        return $user->hasRole(UserRole::Admin->value)
            || $user->mahasiswa?->id === $logbook->mahasiswa_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Mahasiswa->value) && $user->mahasiswa()->exists();
    }

    public function update(User $user, Logbook $logbook): bool
    {
        return $user->mahasiswa?->id === $logbook->mahasiswa_id
            && $logbook->status === 'pending';
    }

    public function approve(User $user): bool
    {
        return $user->hasRole(UserRole::Admin->value);
    }

    public function reject(User $user): bool
    {
        return $user->hasRole(UserRole::Admin->value);
    }
}

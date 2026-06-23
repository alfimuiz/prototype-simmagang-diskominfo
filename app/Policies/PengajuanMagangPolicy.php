<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\PengajuanMagang;
use App\Models\User;

class PengajuanMagangPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([UserRole::Admin->value, UserRole::Mahasiswa->value]);
    }

    public function view(User $user, PengajuanMagang $pengajuanMagang): bool
    {
        return $user->hasRole(UserRole::Admin->value)
            || $user->mahasiswa?->id === $pengajuanMagang->mahasiswa_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Mahasiswa->value) && $user->mahasiswa()->exists();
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

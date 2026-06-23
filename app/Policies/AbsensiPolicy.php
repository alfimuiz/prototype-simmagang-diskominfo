<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Absensi;
use App\Models\User;

class AbsensiPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([UserRole::Admin->value, UserRole::Mahasiswa->value]);
    }

    public function view(User $user, Absensi $absensi): bool
    {
        return $user->hasRole(UserRole::Admin->value)
            || $user->mahasiswa?->id === $absensi->mahasiswa_id;
    }

    public function checkIn(User $user): bool
    {
        return $user->hasRole(UserRole::Mahasiswa->value) && $user->mahasiswa()->exists();
    }

    public function checkOut(User $user): bool
    {
        return $this->checkIn($user);
    }
}

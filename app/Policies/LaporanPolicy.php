<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Laporan;
use App\Models\User;

class LaporanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            UserRole::Admin->value,
            UserRole::Mahasiswa->value,
            UserRole::DosenPembimbing->value,
            UserRole::PembimbingLapangan->value,
        ]);
    }

    public function view(User $user, Laporan $laporan): bool
    {
        return $user->hasRole(UserRole::Admin->value)
            || $user->mahasiswa?->id === $laporan->mahasiswa_id
            || $user->dosenPembimbing?->penempatanMagangs()->where('mahasiswa_id', $laporan->mahasiswa_id)->exists()
            || $user->pembimbingLapangan?->penempatanMagangs()->where('mahasiswa_id', $laporan->mahasiswa_id)->exists();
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

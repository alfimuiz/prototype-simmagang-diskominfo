<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Mahasiswa;
use App\Models\User;

class PenilaianPolicy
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

    public function view(User $user, Mahasiswa $mahasiswa): bool
    {
        return $user->hasRole(UserRole::Admin->value)
            || $user->mahasiswa?->id === $mahasiswa->id
            || $user->dosenPembimbing?->penempatanMagangs()->where('mahasiswa_id', $mahasiswa->id)->exists()
            || $user->pembimbingLapangan?->penempatanMagangs()->where('mahasiswa_id', $mahasiswa->id)->exists();
    }

    public function updateDosen(User $user, Mahasiswa $mahasiswa): bool
    {
        return $user->hasRole(UserRole::DosenPembimbing->value)
            && $user->dosenPembimbing?->penempatanMagangs()->where('mahasiswa_id', $mahasiswa->id)->exists();
    }

    public function updatePembimbing(User $user, Mahasiswa $mahasiswa): bool
    {
        return $user->hasRole(UserRole::PembimbingLapangan->value)
            && $user->pembimbingLapangan?->penempatanMagangs()->where('mahasiswa_id', $mahasiswa->id)->exists();
    }
}

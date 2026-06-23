<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Certificate;
use App\Models\User;

class CertificatePolicy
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

    public function view(User $user, Certificate $certificate): bool
    {
        return $user->hasRole(UserRole::Admin->value)
            || $user->mahasiswa?->id === $certificate->mahasiswa_id
            || $user->dosenPembimbing?->penempatanMagangs()->where('mahasiswa_id', $certificate->mahasiswa_id)->exists()
            || $user->pembimbingLapangan?->penempatanMagangs()->where('mahasiswa_id', $certificate->mahasiswa_id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Admin->value);
    }

    public function update(User $user, Certificate $certificate): bool
    {
        return $user->hasRole(UserRole::Admin->value);
    }

    public function delete(User $user, Certificate $certificate): bool
    {
        return $user->hasRole(UserRole::Admin->value);
    }
}

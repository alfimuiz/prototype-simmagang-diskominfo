<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Divisi;
use App\Models\DosenPembimbing;
use App\Models\Mahasiswa;
use App\Models\PembimbingLapangan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestAccountSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Admin Test',
                'password' => $password,
                'role' => UserRole::Admin->value,
                'status' => UserStatus::Active->value,
                'email_verified_at' => now(),
            ],
        );
        $admin->syncRoles([UserRole::Admin->value]);

        $mahasiswa = User::query()->updateOrCreate(
            ['email' => 'mahasiswa@test.com'],
            [
                'name' => 'Mahasiswa Test',
                'password' => $password,
                'role' => UserRole::Mahasiswa->value,
                'status' => UserStatus::Active->value,
                'email_verified_at' => now(),
            ],
        );
        $mahasiswa->syncRoles([UserRole::Mahasiswa->value]);
        Mahasiswa::query()->updateOrCreate(
            ['user_id' => $mahasiswa->id],
            [
                'nim' => 'TEST-MHS-001',
                'prodi' => 'Teknik Informatika',
                'fakultas' => 'Teknik',
                'semester' => 6,
                'no_hp' => '081234567890',
                'alamat' => 'Alamat testing',
            ],
        );

        $dosen = User::query()->updateOrCreate(
            ['email' => 'dosen@test.com'],
            [
                'name' => 'Dosen Test',
                'password' => $password,
                'role' => UserRole::DosenPembimbing->value,
                'status' => UserStatus::Active->value,
                'email_verified_at' => now(),
            ],
        );
        $dosen->syncRoles([UserRole::DosenPembimbing->value]);
        DosenPembimbing::query()->updateOrCreate(
            ['user_id' => $dosen->id],
            [
                'nidn' => 'TEST-DOSEN-001',
                'bidang' => 'Sistem Informasi',
            ],
        );

        $pembimbing = User::query()->updateOrCreate(
            ['email' => 'pembimbing@test.com'],
            [
                'name' => 'Pembimbing Test',
                'password' => $password,
                'role' => UserRole::PembimbingLapangan->value,
                'status' => UserStatus::Active->value,
                'email_verified_at' => now(),
            ],
        );
        $pembimbing->syncRoles([UserRole::PembimbingLapangan->value]);
        PembimbingLapangan::query()->updateOrCreate(
            ['user_id' => $pembimbing->id],
            [
                'nip' => 'TEST-PEMB-001',
                'jabatan' => 'Pembimbing Lapangan',
                'divisi_id' => Divisi::query()->firstOrFail()->id,
            ],
        );
    }
}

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

class UserProfileSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswaUser = User::query()->updateOrCreate(
            ['email' => 'mahasiswa@simmagang.test'],
            [
                'name' => 'Mahasiswa Demo',
                'password' => bcrypt('password'),
                'role' => UserRole::Mahasiswa->value,
                'status' => UserStatus::Active->value,
            ],
        );
        $mahasiswaUser->assignRole(UserRole::Mahasiswa->value);

        Mahasiswa::query()->updateOrCreate(
            ['nim' => 'MHS2026001'],
            [
                'user_id' => $mahasiswaUser->id,
                'prodi' => 'Teknik Informatika',
                'fakultas' => 'Fakultas Teknik',
                'semester' => 6,
                'no_hp' => '081234567890',
                'alamat' => 'Alamat mahasiswa demo',
            ],
        );

        $dosenUser = User::query()->updateOrCreate(
            ['email' => 'dosen@simmagang.test'],
            [
                'name' => 'Dosen Pembimbing Demo',
                'password' => bcrypt('password'),
                'role' => UserRole::DosenPembimbing->value,
                'status' => UserStatus::Active->value,
            ],
        );
        $dosenUser->assignRole(UserRole::DosenPembimbing->value);

        DosenPembimbing::query()->updateOrCreate(
            ['nidn' => '0011223344'],
            [
                'user_id' => $dosenUser->id,
                'bidang' => 'Sistem Informasi',
            ],
        );

        $pembimbingUser = User::query()->updateOrCreate(
            ['email' => 'pembimbing@simmagang.test'],
            [
                'name' => 'Pembimbing Lapangan Demo',
                'password' => bcrypt('password'),
                'role' => UserRole::PembimbingLapangan->value,
                'status' => UserStatus::Active->value,
            ],
        );
        $pembimbingUser->assignRole(UserRole::PembimbingLapangan->value);

        PembimbingLapangan::query()->updateOrCreate(
            ['nip' => '198001012010011001'],
            [
                'user_id' => $pembimbingUser->id,
                'jabatan' => 'Analis Sistem',
                'divisi_id' => Divisi::query()->firstOrFail()->id,
            ],
        );
    }
}

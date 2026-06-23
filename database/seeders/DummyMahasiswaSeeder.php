<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class DummyMahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'budi@simmagang.test'],
            [
                'name' => 'Budi Santoso',
                'password' => bcrypt('password'),
                'role' => 'mahasiswa',
                'status' => 'active',
            ]
        );

        $user->assignRole('mahasiswa');

        Mahasiswa::updateOrCreate(
            ['user_id' => $user->id],
            [
                'user_id' => $user->id,
                'nim' => '231730001',
                'prodi' => 'Informatika',
                'fakultas' => 'Teknik',
                'semester' => 6,
            ]
        );
    }
}

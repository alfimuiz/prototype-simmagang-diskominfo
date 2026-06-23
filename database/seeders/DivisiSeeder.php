<?php

namespace Database\Seeders;

use App\Enums\MasterStatus;
use App\Models\Divisi;
use Illuminate\Database\Seeder;

class DivisiSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Pengembangan Aplikasi',
            'Infrastruktur Teknologi',
            'Data dan Statistik',
            'Persandian',
            'Komunikasi Publik',
            'Tata Kelola SPBE',
        ] as $nama) {
            Divisi::updateOrCreate(
                ['nama_divisi' => $nama],
                [
                    'nama_divisi' => $nama,
                    'status' => MasterStatus::Active->value,
                ]
            );
        }
    }
}

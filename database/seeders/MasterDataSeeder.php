<?php

namespace Database\Seeders;

use App\Enums\MasterStatus;
use App\Models\Divisi;
use App\Models\LokasiMagang;
use App\Models\Periode;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        Divisi::query()->updateOrCreate(
            ['nama_divisi' => 'Aplikasi Informatika'],
            [
                'deskripsi' => 'Pengembangan dan pengelolaan aplikasi layanan pemerintahan.',
                'kuota' => 10,
                'status' => MasterStatus::Active->value,
            ],
        );

        Divisi::query()->updateOrCreate(
            ['nama_divisi' => 'Informasi dan Komunikasi Publik'],
            [
                'deskripsi' => 'Pengelolaan publikasi, dokumentasi, dan komunikasi publik.',
                'kuota' => 8,
                'status' => MasterStatus::Active->value,
            ],
        );

        Periode::query()->updateOrCreate(
            ['nama_periode' => 'Magang 2026', 'tahun' => 2026],
            [
                'start_date' => '2026-01-01',
                'end_date' => '2026-12-31',
                'status' => MasterStatus::Active->value,
            ],
        );

        LokasiMagang::query()->updateOrCreate(
            ['nama' => 'Kantor Diskominfo'],
            [
                'latitude' => -6.20000000,
                'longitude' => 106.81666600,
                'radius_meter' => 100,
            ],
        );
    }
}

<?php

namespace Database\Seeders;

use App\Enums\MasterStatus;
use App\Models\Periode;
use Illuminate\Database\Seeder;

class PeriodeSeeder extends Seeder
{
    public function run(): void
    {
        Periode::updateOrCreate(
            ['nama_periode' => 'Magang Semester Ganjil 2026'],
            [
                'nama_periode' => 'Magang Semester Ganjil 2026',
                'tahun' => 2026,
                'start_date' => '2026-07-01',
                'end_date' => '2026-12-31',
                'status' => MasterStatus::Active->value,
            ]
        );
    }
}

<?php

namespace Tests\Feature\Penilaian;

use App\Enums\LaporanStatus;
use App\Models\Laporan;
use App\Models\Mahasiswa;
use App\Services\PenilaianService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PenilaianServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_penilaian_requires_approved_laporan(): void
    {
        $this->seed();

        $this->expectException(ValidationException::class);

        app(PenilaianService::class)->createOrUpdate(
            Mahasiswa::query()->firstOrFail(),
            90,
            80,
        );
    }

    public function test_penilaian_can_be_created_after_laporan_is_approved(): void
    {
        $this->seed();

        $mahasiswa = Mahasiswa::query()->firstOrFail();

        Laporan::query()->create([
            'mahasiswa_id' => $mahasiswa->id,
            'file_pdf' => 'laporan/demo.pdf',
            'status' => LaporanStatus::Approved->value,
        ]);

        $penilaian = app(PenilaianService::class)->createOrUpdate($mahasiswa, 90, 80);

        $this->assertSame(90, $penilaian->nilai_dosen);
        $this->assertSame(80, $penilaian->nilai_pembimbing);
        $this->assertSame('85.00', $penilaian->nilai_akhir);
    }
}

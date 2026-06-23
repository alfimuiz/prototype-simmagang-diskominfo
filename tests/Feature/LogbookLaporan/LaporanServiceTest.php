<?php

namespace Tests\Feature\LogbookLaporan;

use App\Enums\LaporanStatus;
use App\Enums\LogbookStatus;
use App\Models\Logbook;
use App\Models\Mahasiswa;
use App\Services\LaporanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class LaporanServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_laporan_requires_approved_logbook(): void
    {
        $this->seed();

        $this->expectException(ValidationException::class);

        app(LaporanService::class)->submit(
            Mahasiswa::query()->firstOrFail(),
            'laporan/demo.pdf',
        );
    }

    public function test_laporan_can_be_submitted_after_logbook_is_approved(): void
    {
        $this->seed();

        $mahasiswa = Mahasiswa::query()->firstOrFail();

        Logbook::query()->create([
            'mahasiswa_id' => $mahasiswa->id,
            'tanggal' => '2026-02-01',
            'kegiatan' => 'Membantu dokumentasi aplikasi layanan publik.',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '16:00:00',
            'status' => LogbookStatus::Approved->value,
        ]);

        $laporan = app(LaporanService::class)->submit($mahasiswa, 'laporan/demo.pdf');

        $this->assertSame(LaporanStatus::Pending->value, $laporan->status);
        $this->assertSame('laporan/demo.pdf', $laporan->file_pdf);
    }
}

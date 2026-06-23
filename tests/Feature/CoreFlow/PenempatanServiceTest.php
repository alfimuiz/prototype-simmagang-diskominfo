<?php

namespace Tests\Feature\CoreFlow;

use App\Enums\PengajuanStatus;
use App\Models\Divisi;
use App\Models\DosenPembimbing;
use App\Models\Mahasiswa;
use App\Models\PembimbingLapangan;
use App\Models\PengajuanMagang;
use App\Models\Periode;
use App\Services\PenempatanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PenempatanServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_penempatan_requires_approved_pengajuan(): void
    {
        $pengajuan = $this->createPengajuan(PengajuanStatus::Pending->value);

        $this->expectException(ValidationException::class);

        app(PenempatanService::class)->createFromPengajuan($pengajuan, [
            'dosen_pembimbing_id' => DosenPembimbing::query()->first()->id,
            'pembimbing_lapangan_id' => PembimbingLapangan::query()->first()->id,
            'start_date' => '2026-02-01',
            'end_date' => '2026-05-31',
        ]);
    }

    public function test_mahasiswa_can_only_have_one_active_penempatan(): void
    {
        $pengajuan = $this->createPengajuan(PengajuanStatus::Approved->value);
        $service = app(PenempatanService::class);
        $payload = [
            'dosen_pembimbing_id' => DosenPembimbing::query()->first()->id,
            'pembimbing_lapangan_id' => PembimbingLapangan::query()->first()->id,
            'start_date' => '2026-02-01',
            'end_date' => '2026-05-31',
        ];

        $service->createFromPengajuan($pengajuan, $payload);

        $this->expectException(ValidationException::class);

        $service->createFromPengajuan($pengajuan, $payload);
    }

    private function createPengajuan(string $status): PengajuanMagang
    {
        $this->seed();

        $divisi = Divisi::query()->firstOrFail();
        $mahasiswa = Mahasiswa::query()->firstOrFail();

        return PengajuanMagang::query()->create([
            'mahasiswa_id' => $mahasiswa->id,
            'divisi_id' => $divisi->id,
            'periode_id' => Periode::query()->firstOrFail()->id,
            'surat_pengantar' => 'surat/demo.pdf',
            'cv' => 'cv/demo.pdf',
            'status' => $status,
        ]);
    }
}

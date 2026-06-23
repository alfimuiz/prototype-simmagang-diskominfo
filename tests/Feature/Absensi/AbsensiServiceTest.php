<?php

namespace Tests\Feature\Absensi;

use App\Enums\AbsensiStatus;
use App\Models\LokasiMagang;
use App\Models\Mahasiswa;
use App\Services\AbsensiService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AbsensiServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_check_in_succeeds_when_location_is_inside_radius(): void
    {
        $this->seed();

        $absensi = app(AbsensiService::class)->checkIn(
            Mahasiswa::query()->firstOrFail(),
            LokasiMagang::query()->firstOrFail(),
            -6.20000000,
            106.81666600,
            CarbonImmutable::parse('2026-02-01 08:00:00'),
        );

        $this->assertSame(AbsensiStatus::Hadir->value, $absensi->status);
        $this->assertSame('2026-02-01', $absensi->tanggal->toDateString());
        $this->assertSame(0, $absensi->jarak);
    }

    public function test_check_in_is_rejected_when_location_is_outside_radius(): void
    {
        $this->seed();

        $this->expectException(ValidationException::class);

        app(AbsensiService::class)->checkIn(
            Mahasiswa::query()->firstOrFail(),
            LokasiMagang::query()->firstOrFail(),
            -6.25000000,
            106.81666600,
            CarbonImmutable::parse('2026-02-01 08:00:00'),
        );
    }

    public function test_check_out_requires_check_in_first(): void
    {
        $this->seed();

        $this->expectException(ValidationException::class);

        app(AbsensiService::class)->checkOut(
            Mahasiswa::query()->firstOrFail(),
            LokasiMagang::query()->firstOrFail(),
            -6.20000000,
            106.81666600,
            CarbonImmutable::parse('2026-02-01 17:00:00'),
        );
    }
}

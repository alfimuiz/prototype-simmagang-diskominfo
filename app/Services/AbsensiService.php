<?php

namespace App\Services;

use App\Enums\AbsensiStatus;
use App\Helpers\GpsDistance;
use App\Models\Absensi;
use App\Models\LokasiMagang;
use App\Models\Mahasiswa;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AbsensiService
{
    /**
     * @throws ValidationException
     */
    public function checkIn(
        Mahasiswa $mahasiswa,
        LokasiMagang $lokasiMagang,
        float $latitude,
        float $longitude,
        ?CarbonInterface $time = null,
    ): Absensi {
        $time ??= now();
        $distance = $this->validateRadius($lokasiMagang, $latitude, $longitude);

        return DB::transaction(function () use ($mahasiswa, $latitude, $longitude, $time, $distance): Absensi {
            $attendance = Absensi::query()->firstOrNew([
                'mahasiswa_id' => $mahasiswa->id,
                'tanggal' => $time->toDateString(),
            ]);

            if ($attendance->exists && $attendance->jam_masuk !== null) {
                throw ValidationException::withMessages([
                    'absensi' => 'Mahasiswa sudah melakukan absensi masuk hari ini.',
                ]);
            }

            $attendance->fill([
                'jam_masuk' => $time->format('H:i:s'),
                'lat_masuk' => $latitude,
                'long_masuk' => $longitude,
                'jarak' => $distance,
                'status' => AbsensiStatus::Hadir->value,
            ])->save();

            return $attendance->refresh();
        });
    }

    /**
     * @throws ValidationException
     */
    public function checkOut(
        Mahasiswa $mahasiswa,
        LokasiMagang $lokasiMagang,
        float $latitude,
        float $longitude,
        ?CarbonInterface $time = null,
    ): Absensi {
        $time ??= now();
        $distance = $this->validateRadius($lokasiMagang, $latitude, $longitude);

        return DB::transaction(function () use ($mahasiswa, $latitude, $longitude, $time, $distance): Absensi {
            $attendance = Absensi::query()
                ->where('mahasiswa_id', $mahasiswa->id)
                ->whereDate('tanggal', $time->toDateString())
                ->lockForUpdate()
                ->first();

            if (! $attendance || $attendance->jam_masuk === null) {
                throw ValidationException::withMessages([
                    'absensi' => 'Absensi masuk harus dilakukan sebelum absensi keluar.',
                ]);
            }

            if ($attendance->jam_keluar !== null) {
                throw ValidationException::withMessages([
                    'absensi' => 'Mahasiswa sudah melakukan absensi keluar hari ini.',
                ]);
            }

            $attendance->forceFill([
                'jam_keluar' => $time->format('H:i:s'),
                'lat_keluar' => $latitude,
                'long_keluar' => $longitude,
                'jarak' => $distance,
                'status' => AbsensiStatus::Pulang->value,
            ])->save();

            return $attendance->refresh();
        });
    }

    /**
     * @throws ValidationException
     */
    private function validateRadius(LokasiMagang $lokasiMagang, float $latitude, float $longitude): int
    {
        $distance = GpsDistance::calculateInMeters(
            $latitude,
            $longitude,
            (float) $lokasiMagang->latitude,
            (float) $lokasiMagang->longitude,
        );

        if (! GpsDistance::isWithinRadius($distance, $lokasiMagang->radius_meter)) {
            throw ValidationException::withMessages([
                'lokasi' => 'Absensi ditolak karena lokasi berada di luar radius magang.',
            ]);
        }

        return $distance;
    }
}

<?php

namespace App\Services;

use App\Enums\PenempatanStatus;
use App\Enums\PengajuanStatus;
use App\Models\PenempatanMagang;
use App\Models\PengajuanMagang;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenempatanService
{
    /**
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException
     */
    public function createFromPengajuan(PengajuanMagang $pengajuan, array $data): PenempatanMagang
    {
        if ($pengajuan->status !== PengajuanStatus::Approved->value) {
            throw ValidationException::withMessages([
                'pengajuan' => 'Pengajuan harus approved sebelum penempatan dibuat.',
            ]);
        }

        if (($data['end_date'] ?? null) < ($data['start_date'] ?? null)) {
            throw ValidationException::withMessages([
                'end_date' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            ]);
        }

        return DB::transaction(function () use ($pengajuan, $data): PenempatanMagang {
            $hasActivePlacement = PenempatanMagang::query()
                ->where('mahasiswa_id', $pengajuan->mahasiswa_id)
                ->where('status', PenempatanStatus::Active->value)
                ->lockForUpdate()
                ->exists();

            if ($hasActivePlacement) {
                throw ValidationException::withMessages([
                    'mahasiswa_id' => 'Mahasiswa hanya boleh memiliki satu penempatan aktif.',
                ]);
            }

            return PenempatanMagang::query()->create([
                'mahasiswa_id' => $pengajuan->mahasiswa_id,
                'divisi_id' => $pengajuan->divisi_id,
                'dosen_pembimbing_id' => $data['dosen_pembimbing_id'],
                'pembimbing_lapangan_id' => $data['pembimbing_lapangan_id'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'status' => PenempatanStatus::Active->value,
            ]);
        });
    }

    public function complete(PenempatanMagang $penempatan): PenempatanMagang
    {
        $penempatan->forceFill([
            'status' => PenempatanStatus::Completed->value,
        ])->save();

        return $penempatan->refresh();
    }

    public function cancel(PenempatanMagang $penempatan): PenempatanMagang
    {
        $penempatan->forceFill([
            'status' => PenempatanStatus::Cancelled->value,
        ])->save();

        return $penempatan->refresh();
    }
}

<?php

namespace App\Services;

use App\Enums\PengajuanStatus;
use App\Models\Mahasiswa;
use App\Models\PengajuanMagang;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class PengajuanService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): PengajuanMagang
    {
        return DB::transaction(function () use ($data): PengajuanMagang {
            return PengajuanMagang::query()->create([
                ...$data,
                'status' => $data['status'] ?? PengajuanStatus::Pending->value,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function submit(Mahasiswa $mahasiswa, array $data): PengajuanMagang
    {
        return DB::transaction(function () use ($mahasiswa, $data): PengajuanMagang {
            /** @var UploadedFile $suratPengantar */
            $suratPengantar = $data['surat_pengantar'];
            /** @var UploadedFile $cv */
            $cv = $data['cv'];

            return PengajuanMagang::query()->create([
                'mahasiswa_id' => $mahasiswa->id,
                'divisi_id' => $data['divisi_id'],
                'periode_id' => $data['periode_id'],
                'surat_pengantar' => $suratPengantar->store('pengajuan/surat-pengantar', 'public'),
                'cv' => $cv->store('pengajuan/cv', 'public'),
                'keterangan' => $data['keterangan'] ?? null,
                'status' => PengajuanStatus::Pending->value,
            ]);
        });
    }

    public function approve(PengajuanMagang $pengajuan): PengajuanMagang
    {
        $pengajuan->forceFill([
            'status' => PengajuanStatus::Approved->value,
        ])->save();

        return $pengajuan->refresh();
    }

    public function reject(PengajuanMagang $pengajuan, ?string $keterangan = null): PengajuanMagang
    {
        $pengajuan->forceFill([
            'status' => PengajuanStatus::Rejected->value,
            'keterangan' => $keterangan ?? $pengajuan->keterangan,
        ])->save();

        return $pengajuan->refresh();
    }
}

<?php

namespace App\Services;

use App\Enums\LogbookStatus;
use App\Models\Logbook;
use App\Models\Mahasiswa;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class LogbookService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Logbook
    {
        return DB::transaction(function () use ($data): Logbook {
            return Logbook::query()->create([
                ...$data,
                'status' => $data['status'] ?? LogbookStatus::Pending->value,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function submit(Mahasiswa $mahasiswa, array $data): Logbook
    {
        return DB::transaction(function () use ($mahasiswa, $data): Logbook {
            $logbook = Logbook::query()->firstOrNew([
                'mahasiswa_id' => $mahasiswa->id,
                'tanggal' => $data['tanggal'],
            ]);

            $dokumentasi = $logbook->dokumentasi;

            if (($data['dokumentasi'] ?? null) instanceof UploadedFile) {
                $dokumentasi = $data['dokumentasi']->store('logbook/dokumentasi', 'public');
            }

            $logbook->fill([
                'mahasiswa_id' => $mahasiswa->id,
                'tanggal' => $data['tanggal'],
                'kegiatan' => $data['kegiatan'],
                'jam_mulai' => $data['jam_mulai'],
                'jam_selesai' => $data['jam_selesai'],
                'dokumentasi' => $dokumentasi,
                'status' => LogbookStatus::Pending->value,
                'catatan' => null,
            ])->save();

            return $logbook->refresh();
        });
    }

    public function approve(Logbook $logbook, ?string $catatan = null): Logbook
    {
        $logbook->forceFill([
            'status' => LogbookStatus::Approved->value,
            'catatan' => $catatan ?? $logbook->catatan,
        ])->save();

        return $logbook->refresh();
    }

    public function reject(Logbook $logbook, ?string $catatan = null): Logbook
    {
        $logbook->forceFill([
            'status' => LogbookStatus::Rejected->value,
            'catatan' => $catatan ?? $logbook->catatan,
        ])->save();

        return $logbook->refresh();
    }
}

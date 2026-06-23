<?php

namespace App\Services;

use App\Enums\LaporanStatus;
use App\Enums\LogbookStatus;
use App\Models\Laporan;
use App\Models\Mahasiswa;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LaporanService
{
    /**
     * @throws ValidationException
     */
    public function submit(Mahasiswa $mahasiswa, string $filePdf, ?string $catatan = null): Laporan
    {
        $hasApprovedLogbook = $mahasiswa->logbooks()
            ->where('status', LogbookStatus::Approved->value)
            ->exists();

        if (! $hasApprovedLogbook) {
            throw ValidationException::withMessages([
                'logbook' => 'Logbook harus disetujui sebelum laporan dibuat.',
            ]);
        }

        return DB::transaction(function () use ($mahasiswa, $filePdf, $catatan): Laporan {
            return Laporan::query()->create([
                'mahasiswa_id' => $mahasiswa->id,
                'file_pdf' => $filePdf,
                'status' => LaporanStatus::Pending->value,
                'catatan' => $catatan,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException
     */
    public function submitUpload(Mahasiswa $mahasiswa, array $data): Laporan
    {
        /** @var UploadedFile $file */
        $file = $data['file_pdf'];

        return $this->submit(
            $mahasiswa,
            $file->store('laporan', 'public'),
            $data['catatan'] ?? null,
        );
    }

    public function approve(Laporan $laporan, ?string $catatan = null): Laporan
    {
        $laporan->forceFill([
            'status' => LaporanStatus::Approved->value,
            'catatan' => $catatan ?? $laporan->catatan,
        ])->save();

        return $laporan->refresh();
    }

    public function reject(Laporan $laporan, ?string $catatan = null): Laporan
    {
        $laporan->forceFill([
            'status' => LaporanStatus::Rejected->value,
            'catatan' => $catatan ?? $laporan->catatan,
        ])->save();

        return $laporan->refresh();
    }
}

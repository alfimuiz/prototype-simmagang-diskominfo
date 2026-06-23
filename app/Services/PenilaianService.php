<?php

namespace App\Services;

use App\Enums\LaporanStatus;
use App\Models\Mahasiswa;
use App\Models\Penilaian;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenilaianService
{
    /**
     * @throws ValidationException
     */
    public function createOrUpdate(
        Mahasiswa $mahasiswa,
        ?int $nilaiDosen,
        ?int $nilaiPembimbing,
    ): Penilaian {
        $this->ensureLaporanApproved($mahasiswa);
        $this->ensureScoreIsValid('nilai_dosen', $nilaiDosen);
        $this->ensureScoreIsValid('nilai_pembimbing', $nilaiPembimbing);

        return DB::transaction(function () use ($mahasiswa, $nilaiDosen, $nilaiPembimbing): Penilaian {
            $nilaiAkhir = $this->calculateFinalScore($nilaiDosen, $nilaiPembimbing);

            return Penilaian::query()->updateOrCreate(
                ['mahasiswa_id' => $mahasiswa->id],
                [
                    'nilai_dosen' => $nilaiDosen,
                    'nilai_pembimbing' => $nilaiPembimbing,
                    'nilai_akhir' => $nilaiAkhir,
                ],
            );
        });
    }

    /**
     * @throws ValidationException
     */
    public function updateNilaiDosen(Mahasiswa $mahasiswa, int $nilaiDosen): Penilaian
    {
        $this->ensureLaporanApproved($mahasiswa);
        $this->ensureScoreIsValid('nilai_dosen', $nilaiDosen);

        return DB::transaction(function () use ($mahasiswa, $nilaiDosen): Penilaian {
            $penilaian = Penilaian::query()->firstOrNew(['mahasiswa_id' => $mahasiswa->id]);
            $penilaian->nilai_dosen = $nilaiDosen;
            $penilaian->nilai_akhir = $this->calculateFinalScore($penilaian->nilai_dosen, $penilaian->nilai_pembimbing);
            $penilaian->save();

            return $penilaian->refresh();
        });
    }

    /**
     * @throws ValidationException
     */
    public function updateNilaiPembimbing(Mahasiswa $mahasiswa, int $nilaiPembimbing): Penilaian
    {
        $this->ensureLaporanApproved($mahasiswa);
        $this->ensureScoreIsValid('nilai_pembimbing', $nilaiPembimbing);

        return DB::transaction(function () use ($mahasiswa, $nilaiPembimbing): Penilaian {
            $penilaian = Penilaian::query()->firstOrNew(['mahasiswa_id' => $mahasiswa->id]);
            $penilaian->nilai_pembimbing = $nilaiPembimbing;
            $penilaian->nilai_akhir = $this->calculateFinalScore($penilaian->nilai_dosen, $penilaian->nilai_pembimbing);
            $penilaian->save();

            return $penilaian->refresh();
        });
    }

    /**
     * @throws ValidationException
     */
    private function ensureLaporanApproved(Mahasiswa $mahasiswa): void
    {
        $hasApprovedLaporan = $mahasiswa->laporans()
            ->where('status', LaporanStatus::Approved->value)
            ->exists();

        if (! $hasApprovedLaporan) {
            throw ValidationException::withMessages([
                'laporan' => 'Penilaian hanya bisa dilakukan setelah laporan approved.',
            ]);
        }
    }

    /**
     * @throws ValidationException
     */
    private function ensureScoreIsValid(string $field, ?int $score): void
    {
        if ($score === null) {
            return;
        }

        if ($score < 0 || $score > 100) {
            throw ValidationException::withMessages([
                $field => 'Nilai harus berada di rentang 0 sampai 100.',
            ]);
        }
    }

    private function calculateFinalScore(?int $nilaiDosen, ?int $nilaiPembimbing): ?float
    {
        if ($nilaiDosen === null && $nilaiPembimbing === null) {
            return null;
        }

        if ($nilaiDosen === null) {
            return (float) $nilaiPembimbing;
        }

        if ($nilaiPembimbing === null) {
            return (float) $nilaiDosen;
        }

        return round(($nilaiDosen + $nilaiPembimbing) / 2, 2);
    }
}

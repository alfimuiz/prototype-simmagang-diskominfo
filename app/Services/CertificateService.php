<?php

namespace App\Services;

use App\Enums\LaporanStatus;
use App\Models\Certificate;
use App\Models\Mahasiswa;
use App\Models\PenempatanMagang;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CertificateService
{
    public function generate(Mahasiswa $mahasiswa): Certificate
    {
        $penempatan = PenempatanMagang::query()
            ->with('divisi')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest('end_date')
            ->first();

        if (! $penempatan) {
            throw ValidationException::withMessages(['mahasiswa' => 'Mahasiswa belum memiliki penempatan.']);
        }

        $hasApprovedLaporan = $mahasiswa->laporans()
            ->where('status', LaporanStatus::Approved->value)
            ->exists();

        if (! $hasApprovedLaporan) {
            throw ValidationException::withMessages(['laporan' => 'Laporan mahasiswa belum disetujui.']);
        }

        $penilaian = $mahasiswa->penilaian;

        if (! $penilaian || $penilaian->nilai_dosen === null || $penilaian->nilai_pembimbing === null || $penilaian->nilai_akhir === null) {
            throw ValidationException::withMessages(['penilaian' => 'Nilai dosen dan pembimbing belum lengkap.']);
        }

        $certificate = Certificate::query()->updateOrCreate(
            [
                'mahasiswa_id' => $mahasiswa->id,
                'penempatan_id' => $penempatan->id,
            ],
            [
                'nomor_sertifikat' => $this->numberFor($penempatan),
                'snapshot_nama' => $mahasiswa->user->name,
                'snapshot_nim' => $mahasiswa->nim,
                'snapshot_program_studi' => $mahasiswa->prodi,
                'snapshot_divisi' => $penempatan->divisi->nama_divisi,
                'snapshot_periode_mulai' => $penempatan->start_date,
                'snapshot_periode_selesai' => $penempatan->end_date,
                'snapshot_nilai_akhir' => $penilaian->nilai_akhir,
                'tanggal_terbit' => now()->toDateString(),
                'file_path' => 'certificates/'.$mahasiswa->nim.'-'.$penempatan->id.'.pdf',
                'status' => 'generated',
                'verification_token' => Certificate::query()
                    ->where('mahasiswa_id', $mahasiswa->id)
                    ->where('penempatan_id', $penempatan->id)
                    ->value('verification_token') ?? $this->verificationToken(),
            ],
        );

        return $certificate->load(['mahasiswa.user', 'penempatan.divisi']);
    }

    private function numberFor(PenempatanMagang $penempatan): string
    {
        $year = Carbon::parse($penempatan->end_date)->format('Y');

        return sprintf('CERT/SIMMAGANG/%s/%05d', $year, $penempatan->id);
    }

    private function verificationToken(): string
    {
        do {
            $token = Str::random(64);
        } while (Certificate::query()->where('verification_token', $token)->exists());

        return $token;
    }
}

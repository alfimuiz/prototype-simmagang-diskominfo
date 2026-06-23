<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Enums\PenempatanStatus;
use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\PenempatanMagang;
use App\Models\PengajuanMagang;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $mahasiswa = $request->user()->mahasiswa;
        $penempatanAktif = PenempatanMagang::query()
            ->where('mahasiswa_id', $mahasiswa?->id)
            ->where('status', PenempatanStatus::Active->value)
            ->with('divisi')
            ->first();
        $absensiHariIni = Absensi::query()
            ->where('mahasiswa_id', $mahasiswa?->id)
            ->whereDate('tanggal', today())
            ->first();
        $pengajuanTerakhir = PengajuanMagang::query()
            ->where('mahasiswa_id', $mahasiswa?->id)
            ->latest()
            ->first();

        return view('dashboard', [
            'title' => 'Dashboard Mahasiswa',
            'summary' => [
                'Status Pengajuan' => $pengajuanTerakhir?->status ?? 'belum mengajukan',
                'Divisi Magang' => $penempatanAktif?->divisi?->nama_divisi ?? 'belum aktif',
                'Absensi Hari Ini' => $absensiHariIni?->status ?? 'belum absen',
                'Progress Logbook' => ($mahasiswa?->logbooks()->where('status', 'approved')->count() ?? 0).' disetujui',
                'Progress Laporan' => ($mahasiswa?->laporans()->where('status', 'approved')->count() ?? 0).' disetujui',
            ],
            'secondarySummary' => [
                'Total Pengajuan' => $mahasiswa?->pengajuanMagangs()->count() ?? 0,
                'Logbook Pending' => $mahasiswa?->logbooks()->where('status', 'pending')->count() ?? 0,
                'Nilai Akhir' => $mahasiswa?->penilaian?->nilai_akhir ?? '-',
            ],
            'actions' => [
                ['label' => 'Ajukan Magang', 'url' => route('mahasiswa.pengajuan.create')],
                ['label' => 'Absensi', 'url' => route('mahasiswa.absensi.index')],
                ['label' => 'Isi Logbook', 'url' => route('mahasiswa.logbook.create')],
                ['label' => 'Upload Laporan', 'url' => route('mahasiswa.laporan.create')],
            ],
        ]);
    }
}

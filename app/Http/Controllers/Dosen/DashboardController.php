<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\PenempatanMagang;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $dosen = $request->user()->dosenPembimbing;

        return view('dashboard', [
            'title' => 'Dashboard Dosen Pembimbing',
            'summary' => [
                'Mahasiswa Bimbingan' => $dosen?->penempatanMagangs()->count() ?? 0,
                'Laporan Pending' => $dosen
                    ? Laporan::query()->where('status', 'pending')->whereHas('mahasiswa.penempatanMagangs', fn ($query) => $query->where('dosen_pembimbing_id', $dosen->id))->count()
                    : 0,
                'Penilaian Belum Selesai' => $dosen?->penempatanMagangs()->whereDoesntHave('mahasiswa.penilaian', fn ($query) => $query->whereNotNull('nilai_dosen'))->count() ?? 0,
            ],
            'secondarySummary' => [
                'Penempatan Aktif' => $dosen?->penempatanMagangs()->where('status', 'active')->count() ?? 0,
                'Sudah Dinilai' => $dosen?->penempatanMagangs()->whereHas('mahasiswa.penilaian', fn ($query) => $query->whereNotNull('nilai_dosen'))->count() ?? 0,
            ],
            'actions' => [
                ['label' => 'Input Penilaian', 'url' => route('dosen.penilaian.index')],
            ],
            'itemsTitle' => 'Mahasiswa Bimbingan',
            'items' => PenempatanMagang::query()
                ->where('dosen_pembimbing_id', $dosen?->id)
                ->with(['mahasiswa.user', 'divisi'])
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn (PenempatanMagang $penempatan): array => [
                    'title' => $penempatan->mahasiswa->user->name,
                    'meta' => $penempatan->divisi->nama_divisi.' - '.$penempatan->status,
                    'url' => route('dosen.penilaian.index'),
                ]),
        ]);
    }
}

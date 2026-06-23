<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Logbook;
use App\Models\PenempatanMagang;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $pembimbing = $request->user()->pembimbingLapangan;

        return view('dashboard', [
            'title' => 'Dashboard Pembimbing Lapangan',
            'summary' => [
                'Mahasiswa Dalam Divisi' => $pembimbing?->penempatanMagangs()->count() ?? 0,
                'Logbook Pending' => $pembimbing
                    ? Logbook::query()->where('status', 'pending')->whereHas('mahasiswa.penempatanMagangs', fn ($query) => $query->where('pembimbing_lapangan_id', $pembimbing->id))->count()
                    : 0,
                'Absensi Mahasiswa' => $pembimbing
                    ? Absensi::query()->whereDate('tanggal', today())->whereHas('mahasiswa.penempatanMagangs', fn ($query) => $query->where('pembimbing_lapangan_id', $pembimbing->id))->count()
                    : 0,
            ],
            'secondarySummary' => [
                'Penempatan Aktif' => $pembimbing?->penempatanMagangs()->where('status', 'active')->count() ?? 0,
                'Sudah Dinilai' => $pembimbing?->penempatanMagangs()->whereHas('mahasiswa.penilaian', fn ($query) => $query->whereNotNull('nilai_pembimbing'))->count() ?? 0,
            ],
            'actions' => [
                ['label' => 'Input Penilaian', 'url' => route('pembimbing.penilaian.index')],
            ],
            'itemsTitle' => 'Mahasiswa Magang',
            'items' => PenempatanMagang::query()
                ->where('pembimbing_lapangan_id', $pembimbing?->id)
                ->with(['mahasiswa.user', 'divisi'])
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn (PenempatanMagang $penempatan): array => [
                    'title' => $penempatan->mahasiswa->user->name,
                    'meta' => $penempatan->divisi->nama_divisi.' - '.$penempatan->status,
                    'url' => route('pembimbing.penilaian.index'),
                ]),
        ]);
    }
}

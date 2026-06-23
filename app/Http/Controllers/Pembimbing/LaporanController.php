<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Laporan::class);

        return view('pembimbing.laporan.index', [
            'laporans' => $this->query()->latest()->paginate(10),
        ]);
    }

    public function exportPdf(): Response
    {
        $this->authorize('viewAny', Laporan::class);

        $pdf = Pdf::loadView('reports.laporan', [
            'title' => 'Laporan Mahasiswa Lapangan',
            'laporans' => $this->query()->latest()->get(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-mahasiswa-lapangan.pdf');
    }

    private function query()
    {
        return Laporan::query()
            ->with(['mahasiswa.user', 'mahasiswa.penempatanMagangs.divisi'])
            ->whereHas('mahasiswa.penempatanMagangs', fn ($query) => $query->where('pembimbing_lapangan_id', auth()->user()->pembimbingLapangan?->id));
    }
}

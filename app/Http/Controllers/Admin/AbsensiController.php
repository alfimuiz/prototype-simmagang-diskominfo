<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Divisi;
use App\Models\Mahasiswa;
use App\Models\Periode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Absensi::class);

        $query = $this->filteredQuery($request);

        return view('admin.absensi.index', [
            'absensis' => $query
                ->latest('tanggal')
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'periodes' => Periode::query()->orderByDesc('tahun')->get(),
            'mahasiswas' => Mahasiswa::query()->with('user')->orderBy('nim')->get(),
            'divisis' => Divisi::query()->orderBy('nama_divisi')->get(),
            'filters' => $request->only(['periode_id', 'mahasiswa_id', 'divisi_id', 'tanggal']),
        ]);
    }

    public function print(Request $request): View
    {
        $this->authorize('viewAny', Absensi::class);

        return view('reports.absensi', [
            'title' => 'Rekap Absensi Mahasiswa',
            'absensis' => $this->filteredQuery($request)->latest('tanggal')->get(),
            'filters' => $request->only(['periode_id', 'mahasiswa_id', 'divisi_id', 'tanggal']),
            'isPdf' => false,
        ]);
    }

    public function exportPdf(Request $request): Response
    {
        $this->authorize('viewAny', Absensi::class);

        $pdf = Pdf::loadView('reports.absensi', [
            'title' => 'Rekap Absensi Mahasiswa',
            'absensis' => $this->filteredQuery($request)->latest('tanggal')->get(),
            'filters' => $request->only(['periode_id', 'mahasiswa_id', 'divisi_id', 'tanggal']),
            'isPdf' => true,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('rekap-absensi.pdf');
    }

    private function filteredQuery(Request $request): Builder
    {
        return Absensi::query()
            ->with(['mahasiswa.user', 'mahasiswa.penempatanMagangs.divisi'])
            ->when($request->filled('mahasiswa_id'), fn (Builder $query) => $query->where('mahasiswa_id', $request->integer('mahasiswa_id')))
            ->when($request->filled('tanggal'), fn (Builder $query) => $query->whereDate('tanggal', $request->date('tanggal')))
            ->when($request->filled('divisi_id'), fn (Builder $query) => $query->whereHas('mahasiswa.penempatanMagangs', fn (Builder $placement) => $placement->where('divisi_id', $request->integer('divisi_id'))))
            ->when($request->filled('periode_id'), fn (Builder $query) => $query->whereHas('mahasiswa.pengajuanMagangs', fn (Builder $pengajuan) => $pengajuan->where('periode_id', $request->integer('periode_id'))));
    }
}

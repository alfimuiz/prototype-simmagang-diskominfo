<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Penilaian::class);

        return view('admin.penilaian.index', [
            'penilaians' => Penilaian::query()
                ->with('mahasiswa.user')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function exportPdf(): Response
    {
        $this->authorize('viewAny', Penilaian::class);

        $pdf = Pdf::loadView('reports.penilaian', [
            'title' => 'Rekap Penilaian Magang',
            'penilaians' => Penilaian::query()->with('mahasiswa.user')->latest()->get(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('rekap-penilaian-magang.pdf');
    }
}

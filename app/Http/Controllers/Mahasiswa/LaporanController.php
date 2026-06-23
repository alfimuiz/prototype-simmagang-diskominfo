<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\LaporanRequest;
use App\Models\Laporan;
use App\Services\LaporanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Laporan::class);

        return view('mahasiswa.laporan.index', [
            'laporans' => Laporan::query()
                ->where('mahasiswa_id', auth()->user()->mahasiswa?->id)
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Laporan::class);

        return view('mahasiswa.laporan.create');
    }

    public function store(LaporanRequest $request, LaporanService $service): RedirectResponse
    {
        $service->submitUpload($request->user()->mahasiswa, $request->validated());

        return redirect()->route('mahasiswa.laporan.index')->with('status', 'Laporan berhasil dikirim.');
    }
}

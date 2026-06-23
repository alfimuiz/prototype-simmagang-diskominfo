<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\LogbookRequest;
use App\Models\Logbook;
use App\Services\LogbookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LogbookController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Logbook::class);

        return view('mahasiswa.logbook.index', [
            'logbooks' => Logbook::query()
                ->where('mahasiswa_id', auth()->user()->mahasiswa?->id)
                ->latest('tanggal')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Logbook::class);

        return view('mahasiswa.logbook.create');
    }

    public function store(LogbookRequest $request, LogbookService $service): RedirectResponse
    {
        $service->submit($request->user()->mahasiswa, $request->validated());

        return redirect()->route('mahasiswa.logbook.index')->with('status', 'Logbook berhasil disimpan.');
    }
}

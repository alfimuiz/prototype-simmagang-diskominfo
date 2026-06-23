<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PeriodeRequest;
use App\Models\Periode;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PeriodeController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Periode::class);

        return view('admin.periode.index', [
            'periodes' => Periode::query()->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Periode::class);

        return view('admin.periode.create', ['periode' => new Periode]);
    }

    public function store(PeriodeRequest $request): RedirectResponse
    {
        Periode::query()->create($request->validated());

        return redirect()->route('admin.periode.index')->with('status', 'Periode berhasil dibuat.');
    }

    public function edit(Periode $periode): View
    {
        $this->authorize('update', Periode::class);

        return view('admin.periode.edit', compact('periode'));
    }

    public function update(PeriodeRequest $request, Periode $periode): RedirectResponse
    {
        $periode->update($request->validated());

        return redirect()->route('admin.periode.index')->with('status', 'Periode berhasil diperbarui.');
    }

    public function destroy(Periode $periode): RedirectResponse
    {
        $this->authorize('delete', Periode::class);
        $periode->delete();

        return redirect()->route('admin.periode.index')->with('status', 'Periode berhasil dihapus.');
    }
}

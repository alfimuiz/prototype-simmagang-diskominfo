<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LokasiMagangRequest;
use App\Models\LokasiMagang;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LokasiMagangController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', LokasiMagang::class);

        return view('admin.lokasi-magang.index', [
            'lokasiMagangs' => LokasiMagang::query()->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', LokasiMagang::class);

        return view('admin.lokasi-magang.create', ['lokasiMagang' => new LokasiMagang]);
    }

    public function store(LokasiMagangRequest $request): RedirectResponse
    {
        LokasiMagang::query()->create($request->validated());

        return redirect()->route('admin.lokasi-magang.index')->with('status', 'Lokasi magang berhasil dibuat.');
    }

    public function edit(LokasiMagang $lokasiMagang): View
    {
        $this->authorize('update', LokasiMagang::class);

        return view('admin.lokasi-magang.edit', compact('lokasiMagang'));
    }

    public function update(LokasiMagangRequest $request, LokasiMagang $lokasiMagang): RedirectResponse
    {
        $lokasiMagang->update($request->validated());

        return redirect()->route('admin.lokasi-magang.index')->with('status', 'Lokasi magang berhasil diperbarui.');
    }

    public function destroy(LokasiMagang $lokasiMagang): RedirectResponse
    {
        $this->authorize('delete', LokasiMagang::class);
        $lokasiMagang->delete();

        return redirect()->route('admin.lokasi-magang.index')->with('status', 'Lokasi magang berhasil dihapus.');
    }
}

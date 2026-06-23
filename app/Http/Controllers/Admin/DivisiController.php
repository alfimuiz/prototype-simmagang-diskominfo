<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DivisiRequest;
use App\Models\Divisi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DivisiController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Divisi::class);

        return view('admin.divisi.index', [
            'divisis' => Divisi::query()->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Divisi::class);

        return view('admin.divisi.create', ['divisi' => new Divisi]);
    }

    public function store(DivisiRequest $request): RedirectResponse
    {
        Divisi::query()->create($request->validated());

        return redirect()->route('admin.divisi.index')->with('status', 'Divisi berhasil dibuat.');
    }

    public function edit(Divisi $divisi): View
    {
        $this->authorize('update', Divisi::class);

        return view('admin.divisi.edit', compact('divisi'));
    }

    public function update(DivisiRequest $request, Divisi $divisi): RedirectResponse
    {
        $divisi->update($request->validated());

        return redirect()->route('admin.divisi.index')->with('status', 'Divisi berhasil diperbarui.');
    }

    public function destroy(Divisi $divisi): RedirectResponse
    {
        $this->authorize('delete', Divisi::class);
        $divisi->delete();

        return redirect()->route('admin.divisi.index')->with('status', 'Divisi berhasil dihapus.');
    }
}

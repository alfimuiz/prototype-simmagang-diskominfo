<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Enums\PenempatanStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\AbsensiRequest;
use App\Models\Absensi;
use App\Models\LokasiMagang;
use App\Models\PenempatanMagang;
use App\Services\AbsensiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Absensi::class);

        $mahasiswa = auth()->user()->mahasiswa;

        return view('mahasiswa.absensi.index', [
            'today' => Absensi::query()
                ->where('mahasiswa_id', $mahasiswa?->id)
                ->whereDate('tanggal', today())
                ->first(),
            'absensis' => Absensi::query()
                ->where('mahasiswa_id', $mahasiswa?->id)
                ->latest('tanggal')
                ->paginate(10),
            'lokasiMagangs' => LokasiMagang::query()->orderBy('nama')->get(),
            'penempatanAktif' => PenempatanMagang::query()
                ->where('mahasiswa_id', $mahasiswa?->id)
                ->where('status', PenempatanStatus::Active->value)
                ->first(),
        ]);
    }

    public function checkIn(AbsensiRequest $request, AbsensiService $service): RedirectResponse
    {
        $this->ensureHasActivePlacement();
        $lokasiMagang = LokasiMagang::query()->findOrFail($request->validated('lokasi_magang_id'));

        $service->checkIn(
            $request->user()->mahasiswa,
            $lokasiMagang,
            (float) $request->validated('latitude'),
            (float) $request->validated('longitude'),
        );

        return redirect()->route('mahasiswa.absensi.index')->with('status', 'Absensi masuk berhasil disimpan.');
    }

    public function checkOut(AbsensiRequest $request, AbsensiService $service): RedirectResponse
    {
        $this->ensureHasActivePlacement();
        $lokasiMagang = LokasiMagang::query()->findOrFail($request->validated('lokasi_magang_id'));

        $service->checkOut(
            $request->user()->mahasiswa,
            $lokasiMagang,
            (float) $request->validated('latitude'),
            (float) $request->validated('longitude'),
        );

        return redirect()->route('mahasiswa.absensi.index')->with('status', 'Absensi keluar berhasil disimpan.');
    }

    public function print(): View
    {
        $this->authorize('viewAny', Absensi::class);

        return view('reports.absensi', [
            'title' => 'Riwayat Absensi Saya',
            'absensis' => $this->ownAbsensiQuery()->latest('tanggal')->get(),
            'filters' => [],
            'isPdf' => false,
        ]);
    }

    public function exportPdf(): Response
    {
        $this->authorize('viewAny', Absensi::class);

        $pdf = Pdf::loadView('reports.absensi', [
            'title' => 'Riwayat Absensi Saya',
            'absensis' => $this->ownAbsensiQuery()->latest('tanggal')->get(),
            'filters' => [],
            'isPdf' => true,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('riwayat-absensi-saya.pdf');
    }

    private function ownAbsensiQuery()
    {
        return Absensi::query()
            ->with(['mahasiswa.user', 'mahasiswa.penempatanMagangs.divisi'])
            ->where('mahasiswa_id', auth()->user()->mahasiswa?->id);
    }

    private function ensureHasActivePlacement(): void
    {
        $hasActivePlacement = PenempatanMagang::query()
            ->where('mahasiswa_id', auth()->user()->mahasiswa?->id)
            ->where('status', PenempatanStatus::Active->value)
            ->exists();

        if (! $hasActivePlacement) {
            throw ValidationException::withMessages([
                'penempatan' => 'Absensi hanya dapat dilakukan setelah memiliki penempatan aktif.',
            ]);
        }
    }
}

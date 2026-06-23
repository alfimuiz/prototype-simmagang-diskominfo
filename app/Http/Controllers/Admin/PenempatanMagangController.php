<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PenempatanMagangRequest;
use App\Models\DosenPembimbing;
use App\Models\PembimbingLapangan;
use App\Models\PenempatanMagang;
use App\Models\PengajuanMagang;
use App\Services\AuditLogService;
use App\Services\NotificationService;
use App\Services\PenempatanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PenempatanMagangController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', PenempatanMagang::class);

        return view('admin.penempatan.index', [
            'penempatans' => PenempatanMagang::query()
                ->with(['mahasiswa.user', 'divisi', 'dosenPembimbing.user', 'pembimbingLapangan.user'])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create(PengajuanMagang $pengajuan): View
    {
        $this->authorize('create', PenempatanMagang::class);

        return view('admin.penempatan.create', [
            'pengajuan' => $pengajuan->load(['mahasiswa.user', 'divisi', 'periode']),
            'dosenPembimbings' => DosenPembimbing::query()->with('user')->get(),
            'pembimbingLapangans' => PembimbingLapangan::query()->with('user')->get(),
        ]);
    }

    public function store(PenempatanMagangRequest $request, PengajuanMagang $pengajuan, PenempatanService $service, NotificationService $notifications, AuditLogService $auditLogs): RedirectResponse
    {
        $penempatan = $service->createFromPengajuan($pengajuan, $request->validated())->load(['mahasiswa.user', 'dosenPembimbing.user', 'pembimbingLapangan.user', 'divisi']);
        $notifications->send($penempatan->mahasiswa->user, 'Penempatan Dibuat', 'Anda ditempatkan di '.$penempatan->divisi->nama_divisi.'.');
        $notifications->send($penempatan->dosenPembimbing->user, 'Mahasiswa Bimbingan Baru', $penempatan->mahasiswa->user->name.' menjadi mahasiswa bimbingan Anda.');
        $notifications->send($penempatan->pembimbingLapangan->user, 'Mahasiswa Magang Baru', $penempatan->mahasiswa->user->name.' ditempatkan pada divisi Anda.');
        $auditLogs->record(auth()->user(), 'create_penempatan', 'Admin membuat penempatan magang untuk '.$penempatan->mahasiswa->user->name);

        return redirect()->route('admin.penempatan.index')->with('status', 'Penempatan berhasil dibuat.');
    }
}

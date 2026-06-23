<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Enums\MasterStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\PengajuanMagangRequest;
use App\Models\Divisi;
use App\Models\PengajuanMagang;
use App\Models\Periode;
use App\Services\AuditLogService;
use App\Services\NotificationService;
use App\Services\PengajuanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PengajuanMagangController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', PengajuanMagang::class);

        return view('mahasiswa.pengajuan.index', [
            'pengajuans' => PengajuanMagang::query()
                ->where('mahasiswa_id', auth()->user()->mahasiswa?->id)
                ->with(['divisi', 'periode'])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', PengajuanMagang::class);

        return view('mahasiswa.pengajuan.create', [
            'periodes' => Periode::query()->where('status', MasterStatus::Active->value)->orderByDesc('tahun')->get(),
            'divisis' => Divisi::query()->where('status', MasterStatus::Active->value)->orderBy('nama_divisi')->get(),
        ]);
    }

    public function store(PengajuanMagangRequest $request, PengajuanService $service, NotificationService $notifications, AuditLogService $auditLogs): RedirectResponse
    {
        $pengajuan = $service->submit($request->user()->mahasiswa, $request->validated());
        $notifications->sendToRole('admin', 'Pengajuan Baru', $request->user()->name.' mengirim pengajuan magang baru.');
        $auditLogs->record($request->user(), 'submit_pengajuan', 'Mahasiswa mengirim pengajuan magang untuk divisi '.$pengajuan->divisi->nama_divisi);

        return redirect()->route('mahasiswa.pengajuan.index')->with('status', 'Pengajuan magang berhasil dikirim.');
    }
}

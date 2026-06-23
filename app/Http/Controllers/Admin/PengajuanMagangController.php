<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectPengajuanRequest;
use App\Models\PengajuanMagang;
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

        return view('admin.pengajuan.index', [
            'pengajuans' => PengajuanMagang::query()
                ->with(['mahasiswa.user', 'divisi', 'periode'])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function approve(PengajuanMagang $pengajuan, PengajuanService $service, NotificationService $notifications, AuditLogService $auditLogs): RedirectResponse
    {
        $this->authorize('approve', PengajuanMagang::class);
        $pengajuan = $service->approve($pengajuan);
        $notifications->send($pengajuan->mahasiswa->user, 'Pengajuan Disetujui', 'Pengajuan magang Anda telah disetujui admin.');
        $auditLogs->record(auth()->user(), 'approve_pengajuan', 'Menyetujui pengajuan '.$pengajuan->mahasiswa->user->name);

        return redirect()->route('admin.pengajuan.index')->with('status', 'Pengajuan berhasil disetujui.');
    }

    public function reject(RejectPengajuanRequest $request, PengajuanMagang $pengajuan, PengajuanService $service, NotificationService $notifications, AuditLogService $auditLogs): RedirectResponse
    {
        $validated = $request->validated();
        $pengajuan = $service->reject($pengajuan, $validated['keterangan'] ?? null);
        $notifications->send($pengajuan->mahasiswa->user, 'Pengajuan Ditolak', 'Pengajuan magang Anda ditolak. Silakan cek catatan pada status pengajuan.');
        $auditLogs->record(auth()->user(), 'reject_pengajuan', 'Menolak pengajuan '.$pengajuan->mahasiswa->user->name);

        return redirect()->route('admin.pengajuan.index')->with('status', 'Pengajuan berhasil ditolak.');
    }
}

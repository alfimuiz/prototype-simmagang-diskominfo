<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewRequest;
use App\Models\Laporan;
use App\Services\AuditLogService;
use App\Services\LaporanService;
use App\Services\NotificationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Laporan::class);

        return view('admin.laporan.index', [
            'laporans' => Laporan::query()
                ->with('mahasiswa.user')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function exportPdf(): Response
    {
        $this->authorize('viewAny', Laporan::class);

        $pdf = Pdf::loadView('reports.laporan', [
            'title' => 'Rekap Laporan Magang',
            'laporans' => Laporan::query()->with(['mahasiswa.user', 'mahasiswa.penempatanMagangs.divisi'])->latest()->get(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('rekap-laporan-magang.pdf');
    }

    public function approve(ReviewRequest $request, Laporan $laporan, LaporanService $service, NotificationService $notifications, AuditLogService $auditLogs): RedirectResponse
    {
        $this->authorize('approve', Laporan::class);
        $validated = $request->validated();
        $laporan = $service->approve($laporan, $validated['catatan'] ?? null);
        $notifications->send($laporan->mahasiswa->user, 'Laporan Disetujui', 'Laporan akhir Anda telah disetujui.');
        $auditLogs->record(auth()->user(), 'approve_laporan', 'Menyetujui laporan '.$laporan->mahasiswa->user->name);

        return redirect()->route('admin.laporan.index')->with('status', 'Laporan berhasil disetujui.');
    }

    public function reject(ReviewRequest $request, Laporan $laporan, LaporanService $service, NotificationService $notifications, AuditLogService $auditLogs): RedirectResponse
    {
        $this->authorize('reject', Laporan::class);
        $validated = $request->validated();
        $laporan = $service->reject($laporan, $validated['catatan'] ?? null);
        $notifications->send($laporan->mahasiswa->user, 'Laporan Ditolak', 'Laporan akhir Anda ditolak. Silakan cek catatan review.');
        $auditLogs->record(auth()->user(), 'reject_laporan', 'Menolak laporan '.$laporan->mahasiswa->user->name);

        return redirect()->route('admin.laporan.index')->with('status', 'Laporan berhasil ditolak.');
    }
}

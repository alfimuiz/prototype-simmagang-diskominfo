<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewRequest;
use App\Models\Logbook;
use App\Services\AuditLogService;
use App\Services\LogbookService;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LogbookController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Logbook::class);

        return view('admin.logbook.index', [
            'logbooks' => Logbook::query()
                ->with('mahasiswa.user')
                ->latest('tanggal')
                ->paginate(15),
        ]);
    }

    public function approve(ReviewRequest $request, Logbook $logbook, LogbookService $service, NotificationService $notifications, AuditLogService $auditLogs): RedirectResponse
    {
        $this->authorize('approve', Logbook::class);
        $validated = $request->validated();
        $logbook = $service->approve($logbook, $validated['catatan'] ?? null);
        $notifications->send($logbook->mahasiswa->user, 'Logbook Disetujui', 'Logbook tanggal '.$logbook->tanggal->format('d M Y').' telah disetujui.');
        $auditLogs->record(auth()->user(), 'approve_logbook', 'Menyetujui logbook '.$logbook->mahasiswa->user->name);

        return redirect()->route('admin.logbook.index')->with('status', 'Logbook berhasil disetujui.');
    }

    public function reject(ReviewRequest $request, Logbook $logbook, LogbookService $service, NotificationService $notifications, AuditLogService $auditLogs): RedirectResponse
    {
        $this->authorize('reject', Logbook::class);
        $validated = $request->validated();
        $logbook = $service->reject($logbook, $validated['catatan'] ?? null);
        $notifications->send($logbook->mahasiswa->user, 'Logbook Ditolak', 'Logbook tanggal '.$logbook->tanggal->format('d M Y').' ditolak.');
        $auditLogs->record(auth()->user(), 'reject_logbook', 'Menolak logbook '.$logbook->mahasiswa->user->name);

        return redirect()->route('admin.logbook.index')->with('status', 'Logbook berhasil ditolak.');
    }
}

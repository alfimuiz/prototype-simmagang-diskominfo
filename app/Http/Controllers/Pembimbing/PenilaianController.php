<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Http\Requests\PenilaianRequest;
use App\Models\Mahasiswa;
use App\Models\PenempatanMagang;
use App\Models\Penilaian;
use App\Services\AuditLogService;
use App\Services\NotificationService;
use App\Services\PenilaianService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Penilaian::class);

        return view('pembimbing.penilaian.index', [
            'penempatans' => PenempatanMagang::query()
                ->where('pembimbing_lapangan_id', auth()->user()->pembimbingLapangan?->id)
                ->with(['mahasiswa.user', 'mahasiswa.penilaian', 'mahasiswa.laporans'])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function update(PenilaianRequest $request, Mahasiswa $mahasiswa, PenilaianService $service, NotificationService $notifications, AuditLogService $auditLogs): RedirectResponse
    {
        $this->authorize('updatePembimbing', [Penilaian::class, $mahasiswa]);
        $penilaian = $service->updateNilaiPembimbing($mahasiswa, (int) $request->validated('nilai'));
        $notifications->send($mahasiswa->user, 'Nilai Pembimbing Diperbarui', 'Nilai dari pembimbing lapangan telah diperbarui.');
        if ($penilaian->nilai_akhir !== null && $penilaian->nilai_dosen !== null) {
            $notifications->send($mahasiswa->user, 'Nilai Akhir Tersedia', 'Nilai akhir magang Anda sudah tersedia.');
        }
        $auditLogs->record(auth()->user(), 'update_nilai_pembimbing', 'Mengisi nilai pembimbing untuk '.$mahasiswa->user->name);

        return redirect()->route('pembimbing.penilaian.index')->with('status', 'Nilai pembimbing berhasil disimpan.');
    }
}

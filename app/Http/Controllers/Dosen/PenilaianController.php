<?php

namespace App\Http\Controllers\Dosen;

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

        return view('dosen.penilaian.index', [
            'penempatans' => PenempatanMagang::query()
                ->where('dosen_pembimbing_id', auth()->user()->dosenPembimbing?->id)
                ->with(['mahasiswa.user', 'mahasiswa.penilaian', 'mahasiswa.laporans'])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function update(PenilaianRequest $request, Mahasiswa $mahasiswa, PenilaianService $service, NotificationService $notifications, AuditLogService $auditLogs): RedirectResponse
    {
        $this->authorize('updateDosen', [Penilaian::class, $mahasiswa]);
        $penilaian = $service->updateNilaiDosen($mahasiswa, (int) $request->validated('nilai'));
        $notifications->send($mahasiswa->user, 'Nilai Dosen Diperbarui', 'Nilai dari dosen pembimbing telah diperbarui.');
        if ($penilaian->nilai_akhir !== null && $penilaian->nilai_pembimbing !== null) {
            $notifications->send($mahasiswa->user, 'Nilai Akhir Tersedia', 'Nilai akhir magang Anda sudah tersedia.');
        }
        $auditLogs->record(auth()->user(), 'update_nilai_dosen', 'Mengisi nilai dosen untuk '.$mahasiswa->user->name);

        return redirect()->route('dosen.penilaian.index')->with('status', 'Nilai dosen berhasil disimpan.');
    }
}

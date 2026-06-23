<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\AuditLog;
use App\Models\Divisi;
use App\Models\Laporan;
use App\Models\Logbook;
use App\Models\Mahasiswa;
use App\Models\PenempatanMagang;
use App\Models\PengajuanMagang;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'title' => 'Dashboard Admin',
            'summary' => [
                'Total Mahasiswa' => Mahasiswa::query()->count(),
                'Pengajuan Pending' => PengajuanMagang::query()->where('status', 'pending')->count(),
                'Magang Aktif' => PenempatanMagang::query()->where('status', 'active')->count(),
                'Divisi Tersedia' => Divisi::query()->where('status', 'active')->count(),
            ],
            'secondarySummary' => [
                'Absensi Hari Ini' => Absensi::query()->whereDate('tanggal', today())->count(),
                'Logbook Pending' => Logbook::query()->where('status', 'pending')->count(),
                'Laporan Pending' => Laporan::query()->where('status', 'pending')->count(),
                'Notifikasi Belum Dibaca' => auth()->user()->systemNotifications()->where('is_read', false)->count(),
            ],
            'notificationSummary' => [
                'unread' => auth()->user()->systemNotifications()->where('is_read', false)->count(),
                'total' => auth()->user()->systemNotifications()->count(),
            ],
            'recentActivity' => AuditLog::query()
                ->with('user')
                ->latest()
                ->limit(6)
                ->get(),
            'actions' => [
                ['label' => 'Review Pengajuan', 'url' => route('admin.pengajuan.index')],
                ['label' => 'Review Logbook', 'url' => route('admin.logbook.index')],
                ['label' => 'Review Laporan', 'url' => route('admin.laporan.index')],
                ['label' => 'Lihat Audit Log', 'url' => route('admin.audit-log.index')],
            ],
            'itemsTitle' => 'Pengajuan Terbaru',
            'itemsType' => 'pengajuan',
            'items' => PengajuanMagang::query()
                ->with(['mahasiswa.user', 'divisi', 'periode'])
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn (PengajuanMagang $pengajuan): array => [
                    'title' => $pengajuan->mahasiswa->user->name,
                    'meta' => $pengajuan->divisi->nama_divisi,
                    'periode' => $pengajuan->periode->nama_periode,
                    'status' => $pengajuan->status,
                    'url' => route('admin.pengajuan.index'),
                ]),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Mahasiswa;
use App\Services\AuditLogService;
use App\Services\CertificateService;
use App\Services\NotificationService;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Certificate::class);

        return view('admin.certificates.index', [
            'certificates' => Certificate::query()
                ->with(['mahasiswa.user', 'penempatan.divisi'])
                ->latest()
                ->paginate(15),
            'eligibleMahasiswa' => Mahasiswa::query()
                ->with(['user', 'penempatanMagangs.divisi', 'laporans', 'penilaian'])
                ->whereHas('penempatanMagangs')
                ->whereHas('laporans', fn ($query) => $query->where('status', 'approved'))
                ->whereHas('penilaian', fn ($query) => $query
                    ->whereNotNull('nilai_dosen')
                    ->whereNotNull('nilai_pembimbing')
                    ->whereNotNull('nilai_akhir'))
                ->orderBy('nim')
                ->get(),
        ]);
    }

    public function store(Mahasiswa $mahasiswa, CertificateService $service, NotificationService $notifications, AuditLogService $auditLogs): RedirectResponse
    {
        $this->authorize('create', Certificate::class);

        $certificate = $service->generate($mahasiswa);
        $notifications->send($mahasiswa->user, 'Sertifikat Magang', 'Sertifikat magang Anda sudah tersedia.');
        $auditLogs->record(auth()->user(), 'certificate_generated', 'Certificate generated for '.$mahasiswa->user->name);

        return redirect()->route('admin.certificates.show', $certificate)->with('status', 'Sertifikat berhasil dibuat.');
    }

    public function show(Certificate $certificate): View
    {
        $this->authorize('view', $certificate);

        return view('admin.certificates.show', [
            'certificate' => $certificate->load(['mahasiswa.user', 'penempatan.divisi']),
        ]);
    }

    public function download(Certificate $certificate): Response
    {
        $this->authorize('view', $certificate);

        return $this->pdf($certificate)->download($this->filename($certificate));
    }

    public function preview(Certificate $certificate): Response
    {
        $this->authorize('view', $certificate);

        return $this->pdf($certificate)->stream($this->filename($certificate));
    }

    public function regenerate(Certificate $certificate, CertificateService $service, NotificationService $notifications, AuditLogService $auditLogs): RedirectResponse
    {
        $this->authorize('update', $certificate);

        $certificate = $service->generate($certificate->mahasiswa);
        $notifications->send($certificate->mahasiswa->user, 'Sertifikat Magang', 'Sertifikat magang Anda sudah tersedia.');
        $auditLogs->record(auth()->user(), 'certificate_generated', 'Certificate regenerated for '.$certificate->mahasiswa->user->name);

        return redirect()->route('admin.certificates.show', $certificate)->with('status', 'Sertifikat berhasil dibuat ulang.');
    }

    private function pdf(Certificate $certificate)
    {
        $verificationUrl = route('certificates.verify', $certificate->verification_token);

        return Pdf::loadView('reports.certificate', [
            'certificate' => $certificate->load(['mahasiswa.user', 'penempatan.divisi']),
            'verificationUrl' => $verificationUrl,
            'qrCode' => app(QrCodeService::class)->svgDataUri($verificationUrl),
        ])->setPaper('a4', 'landscape');
    }

    private function filename(Certificate $certificate): string
    {
        return str_replace(['/', '\\'], '-', $certificate->nomor_sertifikat).'.pdf';
    }
}

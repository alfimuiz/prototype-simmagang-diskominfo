<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Certificate::class);

        return view('mahasiswa.certificates.index', [
            'certificates' => Certificate::query()
                ->with(['mahasiswa.user', 'penempatan.divisi'])
                ->where('mahasiswa_id', auth()->user()->mahasiswa?->id)
                ->latest()
                ->paginate(15),
        ]);
    }

    public function show(Certificate $certificate): View
    {
        $this->authorize('view', $certificate);

        return view('mahasiswa.certificates.show', [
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

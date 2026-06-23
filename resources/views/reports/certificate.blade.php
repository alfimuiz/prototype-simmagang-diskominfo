<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Sertifikat Magang</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #111827; margin: 0; }
        .page { border: 10px solid #1d4ed8; padding: 38px; height: 665px; }
        .inner { border: 2px solid #93c5fd; height: 100%; padding: 28px; text-align: center; }
        .logo { width: 72px; height: 72px; border-radius: 50%; border: 2px solid #1d4ed8; margin: 0 auto 14px; line-height: 72px; font-weight: 700; color: #1d4ed8; }
        .agency { font-size: 15px; font-weight: 700; text-transform: uppercase; }
        h1 { font-size: 42px; margin: 22px 0 8px; letter-spacing: 0; }
        .number { font-size: 12px; color: #4b5563; margin-bottom: 24px; }
        .lead { font-size: 14px; margin: 6px 0; }
        .name { font-size: 30px; font-weight: 700; margin: 18px 0 4px; }
        .meta { font-size: 14px; color: #374151; }
        .details { width: 72%; margin: 26px auto; text-align: left; font-size: 14px; border-collapse: collapse; }
        .details td { padding: 6px 8px; }
        .details td:first-child { width: 190px; color: #4b5563; }
        .footer { margin-top: 22px; width: 100%; }
        .qr { width: 180px; text-align: center; font-size: 9px; color: #4b5563; }
        .qr img { width: 104px; height: 104px; margin-bottom: 6px; }
        .signature { text-align: right; font-size: 14px; }
        .signature .space { height: 54px; }
    </style>
</head>
<body>
    <div class="page">
        <div class="inner">
            <div class="logo">DKI</div>
            <div class="agency">Dinas Komunikasi dan Informatika</div>
            <div class="meta">Program Magang SIMMAGANG</div>

            <h1>Sertifikat Magang</h1>
            <div class="number">Nomor: {{ $certificate->nomor_sertifikat }}</div>

            <p class="lead">Diberikan kepada</p>
            <div class="name">{{ $certificate->snapshot_nama }}</div>
            <div class="meta">NIM {{ $certificate->snapshot_nim }} - {{ $certificate->snapshot_program_studi }}</div>

            <p class="lead">telah menyelesaikan program magang dengan rincian berikut.</p>

            <table class="details">
                <tr><td>Divisi</td><td>: {{ $certificate->snapshot_divisi }}</td></tr>
                <tr><td>Periode Magang</td><td>: {{ $certificate->snapshot_periode_mulai->format('d M Y') }} - {{ $certificate->snapshot_periode_selesai->format('d M Y') }}</td></tr>
                <tr><td>Nilai Akhir</td><td>: {{ $certificate->snapshot_nilai_akhir }}</td></tr>
                <tr><td>Tanggal Terbit</td><td>: {{ $certificate->tanggal_terbit->format('d M Y') }}</td></tr>
            </table>

            <table class="footer">
                <tr>
                    <td class="qr">
                        <img src="{{ $qrCode }}" alt="QR Verifikasi">
                        <div>Verifikasi sertifikat:</div>
                        <div>{{ $verificationUrl }}</div>
                    </td>
                    <td class="signature">
                        <div>{{ $certificate->tanggal_terbit->format('d M Y') }}</div>
                        <div>Kepala Dinas</div>
                        <div class="space"></div>
                        <strong>Diskominfo</strong>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>

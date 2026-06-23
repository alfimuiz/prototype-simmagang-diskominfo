<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        .muted { color: #64748b; }
        .toolbar { margin-bottom: 16px; }
        .btn { display: inline-block; padding: 8px 12px; background: #1d4ed8; color: #fff; text-decoration: none; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #eff6ff; color: #1e3a8a; }
        @media print { .toolbar { display: none; } }
    </style>
</head>
<body>
    @if (! $isPdf)
        <div class="toolbar">
            <a href="#" class="btn" onclick="window.print(); return false;">Print</a>
        </div>
    @endif

    <h1>{{ $title }}</h1>
    <div class="muted">Dicetak pada {{ now()->format('d M Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>Mahasiswa</th>
                <th>Divisi</th>
                <th>Tanggal</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>Koordinat Masuk</th>
                <th>Jarak</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($absensis as $absensi)
                <tr>
                    <td>{{ $absensi->mahasiswa->user->name }}<br><span class="muted">{{ $absensi->mahasiswa->nim }}</span></td>
                    <td>{{ $absensi->mahasiswa->penempatanMagangs->first()?->divisi?->nama_divisi ?? '-' }}</td>
                    <td>{{ $absensi->tanggal?->format('d M Y') }}</td>
                    <td>{{ $absensi->jam_masuk ?? '-' }}</td>
                    <td>{{ $absensi->jam_keluar ?? '-' }}</td>
                    <td>{{ $absensi->lat_masuk && $absensi->long_masuk ? $absensi->lat_masuk.', '.$absensi->long_masuk : '-' }}</td>
                    <td>{{ $absensi->jarak !== null ? $absensi->jarak.' m' : '-' }}</td>
                    <td>{{ $absensi->status }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Belum ada data absensi.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

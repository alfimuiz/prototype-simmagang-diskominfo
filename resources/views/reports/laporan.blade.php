<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        .muted { color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #eff6ff; color: #1e3a8a; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <div class="muted">Dicetak pada {{ now()->format('d M Y H:i') }}</div>
    <table>
        <thead>
            <tr>
                <th>Mahasiswa</th>
                <th>Divisi</th>
                <th>Tanggal Upload</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporans as $laporan)
                <tr>
                    <td>{{ $laporan->mahasiswa->user->name }}<br><span class="muted">{{ $laporan->mahasiswa->nim }}</span></td>
                    <td>{{ $laporan->mahasiswa->penempatanMagangs->first()?->divisi?->nama_divisi ?? '-' }}</td>
                    <td>{{ $laporan->created_at?->format('d M Y H:i') }}</td>
                    <td>{{ $laporan->status === 'pending' ? 'submitted' : $laporan->status }}</td>
                    <td>{{ $laporan->catatan ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada laporan.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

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
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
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
                <th>Nilai Dosen</th>
                <th>Nilai Pembimbing</th>
                <th>Nilai Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penilaians as $penilaian)
                <tr>
                    <td>{{ $penilaian->mahasiswa->user->name }}<br><span class="muted">{{ $penilaian->mahasiswa->nim }}</span></td>
                    <td>{{ $penilaian->nilai_dosen ?? '-' }}</td>
                    <td>{{ $penilaian->nilai_pembimbing ?? '-' }}</td>
                    <td>{{ $penilaian->nilai_akhir ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada data penilaian.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

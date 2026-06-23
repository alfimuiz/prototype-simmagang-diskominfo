<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Sertifikat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-900">
    <main class="mx-auto flex min-h-screen max-w-4xl items-center px-4 py-10">
        <section class="w-full overflow-hidden bg-white shadow-2xl">
            <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                <p class="text-xs font-semibold uppercase text-blue-700">SIMMAGANG Diskominfo</p>
                <h1 class="mt-1 text-2xl font-semibold text-slate-950">Verifikasi Sertifikat</h1>
            </div>
            <div class="p-6">
                @if ($certificate)
                    <div class="mb-6 inline-flex rounded bg-emerald-50 px-3 py-1 text-sm font-semibold text-emerald-700">VALID</div>
                    <h2 class="text-xl font-semibold">Sertifikat Magang Terverifikasi</h2>
                    <dl class="mt-6 grid gap-4 text-sm sm:grid-cols-2">
                        <div class="border border-slate-200 p-3"><dt class="text-slate-500">Nama</dt><dd class="font-semibold">{{ $certificate->snapshot_nama }}</dd></div>
                        <div class="border border-slate-200 p-3"><dt class="text-slate-500">Program Studi</dt><dd>{{ $certificate->snapshot_program_studi }}</dd></div>
                        <div class="border border-slate-200 p-3"><dt class="text-slate-500">Divisi</dt><dd>{{ $certificate->snapshot_divisi }}</dd></div>
                        <div class="border border-slate-200 p-3"><dt class="text-slate-500">Nomor Sertifikat</dt><dd>{{ $certificate->nomor_sertifikat }}</dd></div>
                        <div class="border border-slate-200 p-3"><dt class="text-slate-500">Periode Magang</dt><dd>{{ $certificate->snapshot_periode_mulai->format('d M Y') }} - {{ $certificate->snapshot_periode_selesai->format('d M Y') }}</dd></div>
                        <div class="border border-slate-200 p-3"><dt class="text-slate-500">Tanggal Terbit</dt><dd>{{ $certificate->tanggal_terbit->format('d M Y') }}</dd></div>
                        <div class="border border-slate-200 p-3"><dt class="text-slate-500">Nilai Akhir</dt><dd>{{ $certificate->snapshot_nilai_akhir }}</dd></div>
                    </dl>
                @else
                    <div class="mb-6 inline-flex rounded bg-red-50 px-3 py-1 text-sm font-semibold text-red-700">INVALID</div>
                    <h2 class="text-xl font-semibold">Sertifikat Tidak Valid</h2>
                    <p class="mt-3 text-sm text-slate-600">Token verifikasi tidak ditemukan atau sertifikat tidak terdaftar pada sistem SIMMAGANG.</p>
                @endif
            </div>
        </section>
    </main>
</body>
</html>

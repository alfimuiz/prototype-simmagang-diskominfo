<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'SIMMAGANG Diskominfo') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-950 font-sans text-white antialiased">
        <main>
            <section class="glass-grid min-h-screen overflow-hidden">
                <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-5 sm:px-6 lg:px-8">
                    <a href="{{ url('/') }}" class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded bg-white text-sm font-bold text-blue-950">SM</span>
                        <span class="font-semibold">SIMMAGANG Diskominfo</span>
                    </a>
                    <div class="flex items-center gap-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded bg-white px-4 py-2 text-sm font-semibold text-blue-950">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="rounded border border-white/20 px-4 py-2 text-sm font-semibold text-white hover:bg-white/10">Login</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded bg-white px-4 py-2 text-sm font-semibold text-blue-950">Daftar</a>
                            @endif
                        @endauth
                    </div>
                </nav>

                <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:px-8 lg:py-20">
                    <div class="reveal-section flex flex-col justify-center">
                        <span class="inline-flex w-fit rounded bg-cyan-300/15 px-3 py-1 text-xs font-semibold uppercase text-cyan-200">Government internship platform</span>
                        <h1 class="mt-6 text-4xl font-semibold leading-tight sm:text-6xl">SIMMAGANG Diskominfo</h1>
                        <p class="mt-6 max-w-2xl text-lg leading-8 text-blue-100">Ruang kerja digital untuk pengajuan, penempatan, absensi GPS, logbook, laporan, penilaian, sertifikat, dan audit aktivitas magang.</p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ route('login') }}" class="magnetic-action rounded bg-cyan-300 px-5 py-3 text-sm font-semibold text-blue-950 shadow-lg shadow-cyan-950/20">Masuk ke Sistem</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded border border-white/20 px-5 py-3 text-sm font-semibold text-white hover:bg-white/10">Registrasi Mahasiswa</a>
                            @endif
                        </div>
                    </div>

                    <div class="reveal-section border border-white/10 bg-white/10 p-5 shadow-2xl backdrop-blur">
                        <div class="grid gap-3">
                            @foreach ([
                                ['label' => 'Pengajuan', 'value' => 'Status dan dokumen terpantau'],
                                ['label' => 'Absensi GPS', 'value' => 'Check-in dan check-out berbasis radius'],
                                ['label' => 'Nilai Akhir', 'value' => 'Otomatis dari dosen dan pembimbing'],
                                ['label' => 'Sertifikat QR', 'value' => 'Snapshot resmi dengan verifikasi publik'],
                            ] as $item)
                                <div class="rounded border border-white/10 bg-white/10 p-4 transition duration-200 hover:translate-x-1 hover:bg-white/15">
                                    <div class="text-sm text-cyan-100">{{ $item['label'] }}</div>
                                    <div class="mt-1 font-semibold">{{ $item['value'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>

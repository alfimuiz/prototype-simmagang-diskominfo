<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'SIMMAGANG Diskominfo') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 font-sans text-slate-900 antialiased">
        <div class="min-h-screen">
            <x-ui.navbar />
            <main class="mx-auto grid min-h-[calc(100vh-73px)] max-w-7xl gap-8 px-4 py-8 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:px-8 lg:py-12">
                <section class="hidden rounded border border-blue-100 bg-blue-950 p-8 text-white shadow-sm lg:flex lg:flex-col lg:justify-between">
                    <div>
                        <x-ui.badge>SIMMAGANG Diskominfo</x-ui.badge>
                        <h1 class="mt-6 text-3xl font-bold leading-tight">Portal layanan magang yang rapi, transparan, dan terdokumentasi.</h1>
                        <p class="mt-4 leading-7 text-blue-100">Masuk untuk mengelola pengajuan, absensi, logbook, laporan, penilaian, notifikasi, dan audit sesuai peran Anda.</p>
                    </div>
                    <div class="mt-10 grid gap-3 text-sm">
                        <div class="rounded bg-white/10 p-4">Validasi role dan akses data</div>
                        <div class="rounded bg-white/10 p-4">Absensi GPS dan laporan PDF</div>
                        <div class="rounded bg-white/10 p-4">Notifikasi dan audit aktivitas</div>
                    </div>
                </section>

                <section class="flex items-center justify-center">
                    <div class="w-full max-w-md rounded border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                        <a href="{{ url('/') }}" class="mb-6 flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded bg-blue-700 text-sm font-bold text-white">SM</span>
                            <span>
                                <span class="block text-sm font-semibold text-slate-950">SIMMAGANG Diskominfo</span>
                                <span class="block text-xs text-slate-500">Portal autentikasi</span>
                            </span>
                        </a>
                        {{ $slot }}
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>

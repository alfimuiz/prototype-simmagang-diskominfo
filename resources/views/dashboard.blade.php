@php
    $role = auth()->user()->role;
    $isAdmin = $role === \App\Enums\UserRole::Admin->value;
    $isMahasiswa = $role === \App\Enums\UserRole::Mahasiswa->value;
    $workspaceLabel = $isAdmin ? 'Pusat Kendali' : ($isMahasiswa ? 'Ruang Kerja Personal' : 'Ruang Monitoring');
    $intro = $isAdmin
        ? 'Pantau ritme operasional magang dan tindak lanjuti pekerjaan yang memerlukan perhatian.'
        : ($isMahasiswa
            ? 'Satu ruang untuk mengikuti perjalanan magang, dari pengajuan hingga nilai akhir.'
            : 'Fokus pada mahasiswa, pekerjaan review, dan penilaian yang perlu diselesaikan.');
    $tones = ['blue', 'cyan', 'emerald', 'amber'];
@endphp

<x-app-layout>
    <x-slot name="header"><span class="text-base font-semibold text-slate-900">{{ $workspaceLabel }}</span></x-slot>

    <div class="workspace space-y-10">
        <section class="workspace-hero relative overflow-hidden border-b border-slate-200 pb-8" data-pointer-surface>
            <div class="pointer-accent" aria-hidden="true"></div>
            <div class="relative grid gap-8 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-end">
                <div class="max-w-3xl">
                    <div class="flex items-center gap-3 text-xs font-semibold uppercase text-blue-700">
                        <span class="h-px w-8 bg-blue-600"></span>{{ $workspaceLabel }}
                    </div>
                    <h1 class="mt-5 text-3xl font-bold leading-tight text-slate-950 sm:text-4xl">{{ $title ?? 'Dashboard' }}</h1>
                    <p class="mt-3 max-w-2xl text-base leading-7 text-slate-600">{{ $intro }}</p>
                </div>
                <div class="flex items-center gap-3 text-sm text-slate-500">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </section>

        @if (! empty($summary))
            <section aria-label="Ringkasan" class="grid gap-x-7 gap-y-4 sm:grid-cols-2 {{ count($summary) >= 4 ? 'xl:grid-cols-4' : 'xl:grid-cols-3' }}">
                @foreach ($summary as $label => $value)
                    <x-ui.stat-block :label="$label" :value="$value" :index="$loop->index" :tone="$tones[$loop->index % 4]" />
                @endforeach
            </section>
        @endif

        @if ($isMahasiswa && ! empty($summary))
            <section class="reveal-section rounded-lg bg-blue-950 px-6 py-7 text-white shadow-xl sm:px-8">
                <div class="grid gap-8 lg:grid-cols-[240px_1fr] lg:items-center">
                    <div><p class="text-xs font-semibold uppercase text-cyan-300">Perjalanan Magang</p><h2 class="mt-2 text-xl font-semibold">Progress Anda</h2><p class="mt-2 text-sm leading-6 text-blue-100">Setiap tahap mencerminkan status terbaru di sistem.</p></div>
                    <x-ui.progress-section :steps="[
                        ['label' => 'Pengajuan', 'value' => $summary['Status Pengajuan'] ?? '-', 'complete' => ($summary['Status Pengajuan'] ?? '') === 'approved'],
                        ['label' => 'Penempatan', 'value' => $summary['Divisi Magang'] ?? '-', 'complete' => ($summary['Divisi Magang'] ?? 'belum aktif') !== 'belum aktif'],
                        ['label' => 'Logbook', 'value' => $summary['Progress Logbook'] ?? '-', 'complete' => ! str_starts_with($summary['Progress Logbook'] ?? '0', '0')],
                        ['label' => 'Laporan', 'value' => $summary['Progress Laporan'] ?? '-', 'complete' => ! str_starts_with($summary['Progress Laporan'] ?? '0', '0')],
                    ]" />
                </div>
            </section>
        @endif

        <section class="grid gap-10 xl:grid-cols-[minmax(0,1.55fr)_minmax(280px,.65fr)]">
            <div class="space-y-10">
                @if (! empty($secondarySummary))
                    <section class="reveal-section">
                        <div class="mb-5 flex items-end justify-between gap-4"><div><p class="text-xs font-semibold uppercase text-blue-700">Status langsung</p><h2 class="mt-1 text-xl font-semibold text-slate-950">Informasi Operasional</h2></div><span class="text-xs text-slate-400">Diperbarui hari ini</span></div>
                        <dl class="divide-y divide-slate-200 border-y border-slate-200">
                            @foreach ($secondarySummary as $label => $value)
                                <div class="group flex items-center justify-between gap-6 py-4 transition-all hover:px-2 hover:bg-white"><dt class="text-sm text-slate-600">{{ $label }}</dt><dd class="text-right text-lg font-semibold text-blue-950">{{ $value }}</dd></div>
                            @endforeach
                        </dl>
                    </section>
                @endif

                @if (! empty($items) && $items->isNotEmpty())
                    <section class="reveal-section">
                        <div class="mb-5"><p class="text-xs font-semibold uppercase text-blue-700">Fokus terkini</p><h2 class="mt-1 text-xl font-semibold text-slate-950">{{ $itemsTitle ?? 'Data Terbaru' }}</h2></div>
                        <div class="divide-y divide-slate-200 border-y border-slate-200">
                            @foreach ($items as $item)
                                <a href="{{ $item['url'] }}" class="group grid gap-2 py-5 transition-all duration-200 hover:px-3 hover:bg-white sm:grid-cols-[40px_1fr_auto] sm:items-center">
                                    <span class="hidden text-xs font-semibold text-slate-400 sm:block">0{{ $loop->iteration }}</span>
                                    <span><strong class="block text-sm text-slate-900">{{ $item['title'] }}</strong><small class="mt-1 block text-sm text-slate-500">{{ $item['meta'] }}{{ isset($item['periode']) ? ' · '.$item['periode'] : '' }}</small></span>
                                    <span class="flex items-center gap-3 text-sm font-semibold text-blue-700">{{ $item['status'] ?? 'Lihat detail' }}<span class="transition-transform group-hover:translate-x-1">→</span></span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @elseif (! isset($items) || $items->isEmpty())
                    <x-ui.empty-state title="Ruang kerja masih bersih" description="Item yang perlu ditinjau akan muncul otomatis di bagian ini." />
                @endif
            </div>

            <aside class="space-y-9 xl:border-l xl:border-slate-200 xl:pl-8">
                @if (! empty($actions))
                    <section><p class="text-xs font-semibold uppercase text-blue-700">Langkah berikutnya</p><h2 class="mt-1 text-lg font-semibold text-slate-950">Aksi Kontekstual</h2><div class="mt-4 divide-y divide-slate-200 border-y border-slate-200">@foreach ($actions as $action)<a href="{{ $action['url'] }}" class="magnetic-action group flex items-center justify-between py-3.5 text-sm font-medium text-slate-700 transition hover:px-2 hover:text-blue-700"><span>{{ $action['label'] }}</span><span class="transition-transform group-hover:translate-x-1">↗</span></a>@endforeach</div></section>
                @endif

                @if (! empty($recentActivity))
                    <section><p class="text-xs font-semibold uppercase text-blue-700">Jejak sistem</p><h2 class="mb-4 mt-1 text-lg font-semibold text-slate-950">Aktivitas Terbaru</h2><x-ui.activity-timeline :activities="$recentActivity" /></section>
                @endif

                @if (! empty($notificationSummary))
                    <a href="{{ route('notifications.index') }}" class="group block rounded-lg bg-gradient-to-br from-blue-700 to-blue-950 p-5 text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl"><p class="text-xs font-semibold uppercase text-blue-200">Notifikasi</p><div class="mt-4 flex items-end justify-between"><strong class="text-3xl">{{ $notificationSummary['unread'] }}</strong><span class="text-sm text-blue-100">dari {{ $notificationSummary['total'] }} pesan</span></div><div class="mt-4 h-px bg-white/20"></div><p class="mt-3 text-sm">Buka pusat notifikasi <span class="inline-block transition-transform group-hover:translate-x-1">→</span></p></a>
                @endif
            </aside>
        </section>
    </div>
</x-app-layout>

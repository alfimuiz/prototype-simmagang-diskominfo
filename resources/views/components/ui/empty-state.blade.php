@props(['title' => 'Belum ada data', 'description' => 'Data akan muncul setelah aktivitas tersedia.'])

<div {{ $attributes->merge(['class' => 'flex min-h-36 flex-col items-center justify-center border-y border-dashed border-slate-200 px-5 py-8 text-center']) }}>
    <span class="mb-3 flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-400" aria-hidden="true">—</span>
    <p class="text-sm font-semibold text-slate-800">{{ $title }}</p>
    <p class="mt-1 max-w-sm text-xs leading-5 text-slate-500">{{ $description }}</p>
</div>

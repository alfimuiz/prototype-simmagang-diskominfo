@props(['label', 'value', 'index' => 0, 'tone' => 'blue'])

@php
    $tones = [
        'blue' => 'bg-blue-600',
        'cyan' => 'bg-cyan-500',
        'emerald' => 'bg-emerald-500',
        'amber' => 'bg-amber-500',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'group relative border-l border-slate-200 py-3 pl-5 first:border-l-0 first:pl-0']) }} data-pointer-surface>
    <span class="mb-4 block h-1 w-8 rounded-full transition-all duration-300 group-hover:w-14 {{ $tones[$tone] ?? $tones['blue'] }}"></span>
    <p class="text-xs font-semibold uppercase text-slate-500">{{ $label }}</p>
    <p class="stat-value mt-2 break-words text-2xl font-bold text-slate-950" data-counter>{{ $value }}</p>
    <span class="mt-2 block text-xs text-slate-400">0{{ $index + 1 }}</span>
</div>

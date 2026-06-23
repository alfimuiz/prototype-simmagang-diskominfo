@props(['tone' => 'blue'])

@php
    $classes = [
        'blue' => 'bg-blue-100 text-blue-800',
        'green' => 'bg-emerald-100 text-emerald-800',
        'yellow' => 'bg-amber-100 text-amber-800',
        'red' => 'bg-red-100 text-red-800',
        'slate' => 'bg-slate-100 text-slate-700',
    ][$tone] ?? 'bg-blue-100 text-blue-800';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded px-2.5 py-1 text-xs font-semibold '.$classes]) }}>
    {{ $slot }}
</span>

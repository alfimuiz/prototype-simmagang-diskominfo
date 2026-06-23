@props(['tone' => 'blue'])

@php
    $classes = [
        'blue' => 'border-blue-200 bg-blue-50 text-blue-800',
        'green' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'yellow' => 'border-amber-200 bg-amber-50 text-amber-800',
        'red' => 'border-red-200 bg-red-50 text-red-800',
    ][$tone] ?? 'border-blue-200 bg-blue-50 text-blue-800';
@endphp

<div {{ $attributes->merge(['class' => 'rounded border px-4 py-3 text-sm '.$classes]) }}>
    {{ $slot }}
</div>

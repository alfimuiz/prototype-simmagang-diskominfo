@props(['variant' => 'primary', 'href' => null, 'type' => 'button'])

@php
    $classes = [
        'primary' => 'bg-blue-700 text-white hover:bg-blue-800 focus:ring-blue-500',
        'secondary' => 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 focus:ring-blue-500',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500',
    ][$variant] ?? 'bg-blue-700 text-white hover:bg-blue-800 focus:ring-blue-500';
    $base = 'ui-interactive inline-flex min-h-10 items-center justify-center rounded-md px-4 py-2 text-sm font-semibold shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:pointer-events-none disabled:opacity-50';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $base.' '.$classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $base.' '.$classes]) }}>{{ $slot }}</button>
@endif

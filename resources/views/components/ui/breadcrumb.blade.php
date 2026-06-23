@props(['items' => []])

<nav class="mb-4 flex flex-wrap items-center gap-2 text-sm text-slate-500" aria-label="Breadcrumb">
    <a href="{{ route('dashboard') }}" class="font-medium text-blue-700 hover:text-blue-900">Dashboard</a>
    @foreach ($items as $item)
        <span>/</span>
        @if (! empty($item['url']))
            <a href="{{ $item['url'] }}" class="font-medium text-blue-700 hover:text-blue-900">{{ $item['label'] }}</a>
        @else
            <span class="font-medium text-slate-700">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>

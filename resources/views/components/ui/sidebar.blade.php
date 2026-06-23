@props(['menus' => [], 'dashboardRoute' => 'dashboard'])

<nav {{ $attributes->merge(['class' => 'space-y-1']) }}>
    @foreach ($menus as $menu)
        @php($isActive = request()->routeIs($menu['active']))
        <a href="{{ route($menu['route']) }}" @class([
            'group relative flex min-h-11 items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-all duration-200',
            'bg-white text-blue-950 shadow-sm' => $isActive,
            'text-blue-50 hover:translate-x-0.5 hover:bg-white/10 hover:text-white' => ! $isActive,
        ]) aria-current="{{ $isActive ? 'page' : 'false' }}">
            @if ($isActive)
                <span class="absolute -left-4 h-7 w-1 rounded-r-full bg-cyan-300" aria-hidden="true"></span>
            @endif
            <span class="flex h-8 w-8 items-center justify-center rounded text-[10px] font-bold transition-transform duration-200 group-hover:scale-105 {{ $isActive ? 'bg-blue-100 text-blue-800' : 'bg-white/10 text-blue-100' }}">{{ $menu['icon'] }}</span>
            <span>{{ $menu['label'] }}</span>
            <svg class="ml-auto h-4 w-4 -translate-x-1 opacity-0 transition-all duration-200 group-hover:translate-x-0 group-hover:opacity-70" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="m7.5 4.5 5 5-5 5" /></svg>
        </a>
    @endforeach
</nav>

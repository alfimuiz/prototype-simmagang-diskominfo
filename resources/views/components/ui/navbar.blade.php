<nav {{ $attributes->merge(['class' => 'border-b border-slate-200 bg-white']) }}>
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded bg-blue-700 text-sm font-bold text-white">SM</span>
            <span class="font-semibold text-slate-950">SIMMAGANG Diskominfo</span>
        </a>
        <div class="flex items-center gap-2">
            @auth
                <x-ui.button :href="route('dashboard')">Dashboard</x-ui.button>
            @else
                <x-ui.button variant="secondary" :href="route('login')">Login</x-ui.button>
                @if (Route::has('register'))
                    <x-ui.button :href="route('register')">Daftar</x-ui.button>
                @endif
            @endauth
        </div>
    </div>
</nav>

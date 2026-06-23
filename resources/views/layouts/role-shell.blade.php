@php
    $header = $header ?? null;
    $roleTitle = $roleTitle ?? 'SIMMAGANG';
    $roleSubtitle = $roleSubtitle ?? 'Diskominfo';
    $dashboardRoute = $dashboardRoute ?? 'dashboard';
    $menus = $menus ?? [];
    $user = auth()->user();
    $unreadNotifications = $user->systemNotifications()->where('is_read', false)->latest()->limit(5)->get();
    $unreadNotificationCount = $user->systemNotifications()->where('is_read', false)->count();
    $activeMenu = collect($menus)->first(fn ($menu) => request()->routeIs($menu['active']));
@endphp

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
    <body class="font-sans text-slate-900 antialiased">
        <div x-data="{ mobileNav: false }" class="min-h-screen bg-slate-100">
            <aside class="fixed inset-y-0 left-0 z-30 hidden w-72 border-r border-slate-200 bg-slate-950 text-white lg:flex lg:flex-col">
                <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
                    <a href="{{ route($dashboardRoute) }}" class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded bg-cyan-300 text-sm font-bold text-blue-950">SM</span>
                        <span>
                            <strong class="block text-sm">SIMMAGANG</strong>
                            <small class="block text-xs text-blue-200">Diskominfo</small>
                        </span>
                    </a>
                </div>

                <div class="border-b border-white/10 px-6 py-5">
                    <p class="text-xs font-semibold uppercase text-cyan-200">{{ $roleTitle }}</p>
                    <p class="mt-1 text-sm text-blue-100">{{ $roleSubtitle }}</p>
                </div>

                <nav class="ui-scrollbar flex-1 space-y-1 overflow-y-auto px-3 py-5" aria-label="Navigasi utama">
                    @foreach ($menus as $menu)
                        @php($isActive = request()->routeIs($menu['active']))
                        <a href="{{ route($menu['route']) }}" @class([
                            'group relative flex min-h-12 items-center gap-3 rounded-md px-3 text-sm font-semibold transition duration-200',
                            'bg-white text-blue-950 shadow-lg shadow-blue-950/20' => $isActive,
                            'text-blue-100 hover:bg-white/10 hover:text-white' => ! $isActive,
                        ]) aria-current="{{ $isActive ? 'page' : 'false' }}">
                            <span class="flex h-8 w-8 items-center justify-center rounded text-[10px] font-bold {{ $isActive ? 'bg-blue-100 text-blue-800' : 'bg-white/10 text-blue-100' }}">{{ $menu['icon'] }}</span>
                            <span>{{ $menu['label'] }}</span>
                            <span class="ml-auto text-lg opacity-0 transition group-hover:translate-x-0.5 group-hover:opacity-70">›</span>
                        </a>
                    @endforeach
                </nav>

                <div class="border-t border-white/10 p-4">
                    <a href="{{ route('notifications.index') }}" class="block rounded-md bg-white/10 p-4 transition hover:bg-white/15">
                        <p class="text-xs font-semibold uppercase text-cyan-200">Notifikasi</p>
                        <p class="mt-2 text-2xl font-semibold">{{ $unreadNotificationCount }}</p>
                        <p class="mt-1 text-xs text-blue-100">pesan belum dibaca</p>
                    </a>
                </div>
            </aside>

            <div x-show="mobileNav" x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" @click="mobileNav = false"></div>
            <aside x-show="mobileNav" x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed inset-y-0 left-0 z-50 w-[min(88vw,340px)] bg-slate-950 p-5 text-white shadow-2xl lg:hidden" style="display:none">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <div><p class="font-semibold">SIMMAGANG</p><p class="text-xs text-blue-200">{{ $roleTitle }}</p></div>
                    <button type="button" @click="mobileNav=false" class="rounded-md p-2 hover:bg-white/10">&times;</button>
                </div>
                <nav class="mt-5 space-y-1">
                    @foreach ($menus as $menu)
                        <a href="{{ route($menu['route']) }}" class="flex min-h-12 items-center gap-3 rounded-md px-3 text-sm font-semibold {{ request()->routeIs($menu['active']) ? 'bg-white text-blue-950' : 'text-blue-100 hover:bg-white/10' }}">
                            <span class="w-7 text-[10px] font-bold">{{ $menu['icon'] }}</span>{{ $menu['label'] }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            <div class="lg:pl-72">
                <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/90 backdrop-blur-xl">
                    <div class="flex h-20 items-center gap-4 px-4 sm:px-6 lg:px-8">
                        <button type="button" class="flex h-10 w-10 items-center justify-center rounded-md border border-slate-200 text-slate-600 lg:hidden" @click="mobileNav = true" title="Buka navigasi">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" /></svg>
                        </button>

                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase text-blue-700">{{ $activeMenu['label'] ?? $roleTitle }}</p>
                            <div class="mt-1 text-xl font-semibold text-slate-950">@isset($header){{ $header }}@else{{ $activeMenu['label'] ?? $roleTitle }}@endisset</div>
                        </div>

                        <div class="ml-auto flex items-center gap-2">
                            <x-dropdown align="right" width="w-80">
                                <x-slot name="trigger">
                                    <button class="ui-interactive relative flex h-10 w-10 items-center justify-center rounded-md border border-slate-200 text-slate-600 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-800" title="Notifikasi">
                                        <span class="sr-only">Notifikasi</span>
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" /></svg>
                                        @if ($unreadNotificationCount > 0)<span class="notification-pulse absolute -right-1.5 -top-1.5 min-w-5 rounded-full bg-red-600 px-1 text-center text-[10px] font-bold text-white">{{ $unreadNotificationCount }}</span>@endif
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <div class="border-b border-slate-100 px-4 py-3"><p class="text-sm font-semibold text-slate-900">Pusat Notifikasi</p><p class="text-xs text-slate-500">{{ $unreadNotificationCount }} belum dibaca</p></div>
                                    @forelse ($unreadNotifications as $notification)
                                        <x-dropdown-link :href="route('notifications.index')"><span class="block font-semibold">{{ $notification->title }}</span><span class="mt-0.5 block truncate text-xs text-slate-500">{{ $notification->message }}</span></x-dropdown-link>
                                    @empty
                                        <div class="px-4 py-5 text-center text-sm text-slate-500">Semua sudah terbaca.</div>
                                    @endforelse
                                    <x-dropdown-link :href="route('notifications.index')">Lihat semua notifikasi &rarr;</x-dropdown-link>
                                </x-slot>
                            </x-dropdown>

                            <x-dropdown align="right" width="w-56">
                                <x-slot name="trigger">
                                    <button class="group flex h-10 items-center gap-2 rounded-md border border-slate-200 bg-white px-2 text-sm font-medium transition hover:border-blue-200 hover:bg-blue-50 sm:px-3">
                                        <span class="flex h-7 w-7 items-center justify-center rounded bg-blue-100 text-xs font-bold text-blue-800">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        <span class="hidden max-w-32 truncate sm:block">{{ $user->name }}</span>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <div class="border-b border-slate-100 px-4 py-3"><p class="truncate text-sm font-semibold text-slate-900">{{ $user->name }}</p><p class="truncate text-xs text-slate-500">{{ $user->email }}</p></div>
                                    <x-dropdown-link :href="route('profile.edit')">Kelola profil</x-dropdown-link>
                                    <form method="POST" action="{{ route('logout') }}">@csrf<x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Keluar</x-dropdown-link></form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    </div>
                </header>

                <main class="min-h-[calc(100vh-80px)] px-4 py-7 sm:px-6 lg:px-8 lg:py-10">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>

@props(['name', 'show' => false, 'maxWidth' => 'lg', 'title' => null])

<x-modal :name="$name" :show="$show" :max-width="$maxWidth" {{ $attributes }}>
    <div class="border-b border-slate-200 px-6 py-4">
        <div class="flex items-center justify-between gap-4">
            @if ($title)
                <h2 class="text-lg font-semibold text-slate-950">{{ $title }}</h2>
            @endif
            <button type="button" class="ml-auto rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" x-on:click="$dispatch('close')" title="Tutup">
                <span class="sr-only">Tutup</span>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>
        </div>
    </div>
    <div class="px-6 py-5">{{ $slot }}</div>
</x-modal>

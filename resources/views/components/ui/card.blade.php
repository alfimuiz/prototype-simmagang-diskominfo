@props(['title' => null, 'description' => null])

<section {{ $attributes->merge(['class' => 'stagger-item rounded-lg border border-slate-200 bg-white shadow-sm transition-shadow duration-200 hover:shadow-md']) }}>
    @if ($title || $description)
        <div class="border-b border-slate-200 px-5 py-4">
            @if ($title)
                <h3 class="text-base font-semibold text-slate-950">{{ $title }}</h3>
            @endif
            @if ($description)
                <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
            @endif
        </div>
    @endif
    <div class="p-5">
        {{ $slot }}
    </div>
</section>

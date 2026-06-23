@props(['steps' => []])

<ol class="relative grid gap-0 sm:grid-cols-4">
    @foreach ($steps as $index => $step)
        @php($complete = $step['complete'] ?? false)
        <li class="group relative flex gap-4 border-l border-slate-200 pb-7 pl-6 last:pb-0 sm:block sm:border-l-0 sm:border-t sm:pb-0 sm:pl-0 sm:pt-6">
            <span class="absolute -left-2 top-0 flex h-4 w-4 items-center justify-center rounded-full border-2 border-white shadow-sm transition-transform duration-200 group-hover:scale-125 sm:-top-2 sm:left-0 {{ $complete ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
            <div>
                <p class="text-xs font-semibold uppercase {{ $complete ? 'text-emerald-700' : 'text-slate-400' }}">Tahap {{ $index + 1 }}</p>
                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $step['label'] }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $step['value'] }}</p>
            </div>
        </li>
    @endforeach
</ol>

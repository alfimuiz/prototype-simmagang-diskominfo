@props(['activities'])

<div class="relative before:absolute before:bottom-3 before:left-[5px] before:top-3 before:w-px before:bg-slate-200">
    @forelse ($activities as $activity)
        <div class="group relative py-3 pl-7 first:pt-0 last:pb-0">
            <span class="absolute left-0 top-[18px] h-2.5 w-2.5 rounded-full border-2 border-white bg-blue-600 shadow-sm transition-transform group-hover:scale-125" aria-hidden="true"></span>
            <p class="text-sm font-medium leading-6 text-slate-800">{{ $activity->description ?? $activity->action }}</p>
            <p class="mt-0.5 text-xs text-slate-500">{{ $activity->user?->name ?? 'System' }} · {{ $activity->created_at?->format('d M, H:i') }}</p>
        </div>
    @empty
        <x-ui.empty-state title="Belum ada aktivitas" description="Aktivitas penting akan muncul di lini masa ini." />
    @endforelse
</div>

<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Notifikasi</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            @include('partials.flash')
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="divide-y divide-gray-200">
                    @forelse ($notifications as $notification)
                        <div class="flex items-start justify-between gap-4 px-4 py-4">
                            <div>
                                <div class="font-medium text-gray-900">{{ $notification->title }}</div>
                                <div class="mt-1 text-sm text-gray-600">{{ $notification->message }}</div>
                                <div class="mt-2 text-xs text-gray-400">{{ $notification->created_at?->format('d M Y H:i') }}</div>
                            </div>
                            @if (! $notification->is_read)
                                <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                    @csrf @method('PATCH')
                                    <button class="rounded bg-gray-900 px-3 py-2 text-xs font-medium text-white">Dibaca</button>
                                </form>
                            @else
                                <span class="text-xs text-gray-400">Sudah dibaca</span>
                            @endif
                        </div>
                    @empty
                        <div class="px-4 py-6 text-center text-sm text-gray-500">Belum ada notifikasi.</div>
                    @endforelse
                </div>
            </div>
            <div class="mt-4">{{ $notifications->links() }}</div>
        </div>
    </div>
</x-app-layout>

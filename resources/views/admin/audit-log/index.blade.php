<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Audit Log</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                        <tr><th class="px-4 py-3">Waktu</th><th class="px-4 py-3">User</th><th class="px-4 py-3">Aksi</th><th class="px-4 py-3">Deskripsi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($auditLogs as $auditLog)
                            <tr>
                                <td class="px-4 py-3">{{ $auditLog->created_at?->format('d M Y H:i') }}</td>
                                <td class="px-4 py-3">{{ $auditLog->user?->name ?? 'System' }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $auditLog->action }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $auditLog->description ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada audit log.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $auditLogs->links() }}</div>
        </div>
    </div>
</x-app-layout>

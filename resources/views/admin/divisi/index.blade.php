<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Daftar Divisi</h2>
            <a href="{{ route('admin.divisi.create') }}" class="rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white">Tambah</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @include('partials.flash')
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                        <tr><th class="px-4 py-3">Divisi</th><th class="px-4 py-3">Kuota</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($divisis as $divisi)
                            <tr>
                                <td class="px-4 py-3"><div class="font-medium text-gray-900">{{ $divisi->nama_divisi }}</div><div class="text-gray-500">{{ $divisi->deskripsi }}</div></td>
                                <td class="px-4 py-3">{{ $divisi->kuota }}</td>
                                <td class="px-4 py-3">{{ $divisi->status }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.divisi.edit', $divisi) }}" class="text-indigo-600">Edit</a>
                                    <form method="POST" action="{{ route('admin.divisi.destroy', $divisi) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <button class="ms-3 text-red-600" onclick="return confirm('Hapus divisi ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada data divisi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $divisis->links() }}</div>
        </div>
    </div>
</x-app-layout>

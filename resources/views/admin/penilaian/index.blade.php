<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Rekap Penilaian</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @include('partials.flash')
            <div class="mb-4 flex justify-end">
                <a href="{{ route('admin.penilaian.export.pdf') }}" class="rounded bg-blue-700 px-4 py-2 text-sm font-semibold text-white">Export PDF</a>
            </div>
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                        <tr><th class="px-4 py-3">Mahasiswa</th><th class="px-4 py-3">Nilai Dosen</th><th class="px-4 py-3">Nilai Pembimbing</th><th class="px-4 py-3">Nilai Akhir</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($penilaians as $penilaian)
                            <tr>
                                <td class="px-4 py-3"><div class="font-medium text-gray-900">{{ $penilaian->mahasiswa->user->name }}</div><div class="text-gray-500">{{ $penilaian->mahasiswa->nim }}</div></td>
                                <td class="px-4 py-3">{{ $penilaian->nilai_dosen ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $penilaian->nilai_pembimbing ?? '-' }}</td>
                                <td class="px-4 py-3 font-semibold text-gray-900">{{ $penilaian->nilai_akhir ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada data penilaian.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $penilaians->links() }}</div>
        </div>
    </div>
</x-app-layout>

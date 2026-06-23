<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Penilaian Mahasiswa Magang</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @include('partials.flash')
            @if ($errors->any())<div class="mb-4 rounded-md bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                        <tr><th class="px-4 py-3">Mahasiswa</th><th class="px-4 py-3">Laporan</th><th class="px-4 py-3">Nilai Saya</th><th class="px-4 py-3">Nilai Akhir</th><th class="px-4 py-3 text-right">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($penempatans as $penempatan)
                            @php $approved = $penempatan->mahasiswa->laporans->contains('status', 'approved'); @endphp
                            <tr>
                                <td class="px-4 py-3"><div class="font-medium text-gray-900">{{ $penempatan->mahasiswa->user->name }}</div><div class="text-gray-500">{{ $penempatan->mahasiswa->nim }}</div></td>
                                <td class="px-4 py-3">{{ $approved ? 'approved' : 'belum approved' }}</td>
                                <td class="px-4 py-3">{{ $penempatan->mahasiswa->penilaian?->nilai_pembimbing ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $penempatan->mahasiswa->penilaian?->nilai_akhir ?? '-' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('pembimbing.penilaian.update', $penempatan->mahasiswa) }}" class="inline-flex items-center gap-2">
                                        @csrf @method('PATCH')
                                        <input type="number" min="0" max="100" name="nilai" value="{{ old('nilai', $penempatan->mahasiswa->penilaian?->nilai_pembimbing) }}" class="w-24 rounded border-gray-300 text-sm" @disabled(! $approved)>
                                        <button class="rounded bg-gray-900 px-3 py-2 text-xs font-medium text-white disabled:bg-gray-300" @disabled(! $approved)>Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada mahasiswa magang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $penempatans->links() }}</div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Daftar Absensi</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @include('partials.flash')
            <form method="GET" action="{{ route('admin.absensi.index') }}" class="mb-4 grid gap-3 rounded bg-white p-4 shadow sm:grid-cols-2 lg:grid-cols-5">
                <select name="periode_id" class="rounded border-gray-300 text-sm">
                    <option value="">Semua Periode</option>
                    @foreach ($periodes as $periode)
                        <option value="{{ $periode->id }}" @selected(($filters['periode_id'] ?? '') == $periode->id)>{{ $periode->nama_periode }}</option>
                    @endforeach
                </select>
                <select name="mahasiswa_id" class="rounded border-gray-300 text-sm">
                    <option value="">Semua Mahasiswa</option>
                    @foreach ($mahasiswas as $mahasiswa)
                        <option value="{{ $mahasiswa->id }}" @selected(($filters['mahasiswa_id'] ?? '') == $mahasiswa->id)>{{ $mahasiswa->nim }} - {{ $mahasiswa->user->name }}</option>
                    @endforeach
                </select>
                <select name="divisi_id" class="rounded border-gray-300 text-sm">
                    <option value="">Semua Divisi</option>
                    @foreach ($divisis as $divisi)
                        <option value="{{ $divisi->id }}" @selected(($filters['divisi_id'] ?? '') == $divisi->id)>{{ $divisi->nama_divisi }}</option>
                    @endforeach
                </select>
                <input type="date" name="tanggal" value="{{ $filters['tanggal'] ?? '' }}" class="rounded border-gray-300 text-sm">
                <div class="flex flex-wrap gap-2">
                    <button class="rounded bg-blue-700 px-4 py-2 text-sm font-semibold text-white">Filter</button>
                    <a href="{{ route('admin.absensi.index') }}" class="rounded border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700">Reset</a>
                </div>
            </form>
            <div class="mb-4 flex flex-wrap justify-end gap-2">
                <a href="{{ route('admin.absensi.print', request()->query()) }}" target="_blank" class="rounded border border-blue-700 px-4 py-2 text-sm font-semibold text-blue-700">Print View</a>
                <a href="{{ route('admin.absensi.export.pdf', request()->query()) }}" class="rounded bg-blue-700 px-4 py-2 text-sm font-semibold text-white">Export PDF</a>
            </div>
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Mahasiswa</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Masuk</th>
                            <th class="px-4 py-3">Keluar</th>
                            <th class="px-4 py-3">Jarak</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($absensis as $absensi)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">{{ $absensi->mahasiswa->user->name }}</div>
                                    <div class="text-gray-500">{{ $absensi->mahasiswa->nim }}</div>
                                </td>
                                <td class="px-4 py-3">{{ $absensi->tanggal?->format('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $absensi->jam_masuk ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $absensi->jam_keluar ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $absensi->jarak !== null ? $absensi->jarak.' m' : '-' }}</td>
                                <td class="px-4 py-3">{{ $absensi->status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data absensi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $absensis->links() }}</div>
        </div>
    </div>
</x-app-layout>

<div class="overflow-hidden bg-white shadow sm:rounded-lg">
    <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
            <tr>
                <th class="px-4 py-3">Mahasiswa</th>
                <th class="px-4 py-3">Tanggal Upload</th>
                <th class="px-4 py-3">File</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse ($laporans as $laporan)
                <tr>
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-900">{{ $laporan->mahasiswa->user->name }}</div>
                        <div class="text-gray-500">{{ $laporan->mahasiswa->nim }}</div>
                    </td>
                    <td class="px-4 py-3">{{ $laporan->created_at?->format('d M Y H:i') }}</td>
                    <td class="px-4 py-3"><a class="text-blue-700" target="_blank" href="{{ asset('storage/'.$laporan->file_pdf) }}">Lihat PDF</a></td>
                    <td class="px-4 py-3">
                        {{ $laporan->status === 'pending' ? 'submitted' : $laporan->status }}
                        @if ($laporan->catatan)<div class="text-xs text-gray-500">{{ $laporan->catatan }}</div>@endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada laporan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

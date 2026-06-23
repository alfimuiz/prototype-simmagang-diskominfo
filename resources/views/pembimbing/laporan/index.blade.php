<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Laporan Mahasiswa Lapangan</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @include('partials.flash')
            <div class="mb-4 flex justify-end">
                <a href="{{ route('pembimbing.laporan.export.pdf') }}" class="rounded bg-blue-700 px-4 py-2 text-sm font-semibold text-white">Export PDF</a>
            </div>
            @include('partials.laporan-table', ['laporans' => $laporans])
            <div class="mt-4">{{ $laporans->links() }}</div>
        </div>
    </div>
</x-app-layout>

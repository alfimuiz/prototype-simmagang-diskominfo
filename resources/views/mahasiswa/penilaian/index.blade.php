<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Nilai Magang</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <dl class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-md bg-gray-50 p-4"><dt class="text-sm text-gray-500">Nilai Dosen</dt><dd class="mt-1 text-2xl font-semibold text-gray-900">{{ $penilaian?->nilai_dosen ?? '-' }}</dd></div>
                    <div class="rounded-md bg-gray-50 p-4"><dt class="text-sm text-gray-500">Nilai Pembimbing</dt><dd class="mt-1 text-2xl font-semibold text-gray-900">{{ $penilaian?->nilai_pembimbing ?? '-' }}</dd></div>
                    <div class="rounded-md bg-gray-50 p-4"><dt class="text-sm text-gray-500">Nilai Akhir</dt><dd class="mt-1 text-2xl font-semibold text-gray-900">{{ $penilaian?->nilai_akhir ?? '-' }}</dd></div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>

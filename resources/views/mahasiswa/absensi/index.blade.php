<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Absensi Magang</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @include('partials.flash')

            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="bg-white p-6 shadow sm:rounded-lg lg:col-span-1">
                    <h3 class="text-base font-semibold text-gray-900">Absensi Hari Ini</h3>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between"><dt class="text-gray-500">Tanggal</dt><dd class="font-medium text-gray-900">{{ now()->format('d M Y') }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Masuk</dt><dd class="font-medium text-gray-900">{{ $today->jam_masuk ?? '-' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Keluar</dt><dd class="font-medium text-gray-900">{{ $today->jam_keluar ?? '-' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Status</dt><dd class="font-medium text-gray-900">{{ $today->status ?? '-' }}</dd></div>
                    </dl>
                </div>

                <div class="bg-white p-6 shadow sm:rounded-lg lg:col-span-2">
                    @if (! $penempatanAktif)
                        <div class="rounded-md bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
                            Absensi tersedia setelah admin membuat penempatan aktif.
                        </div>
                    @elseif ($lokasiMagangs->isEmpty())
                        <div class="rounded-md bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
                            Lokasi magang belum tersedia.
                        </div>
                    @else
                        <form id="absensi-form" method="POST" action="{{ route('mahasiswa.absensi.checkin') }}" class="space-y-4">
                            @csrf
                            <div>
                                <x-input-label for="lokasi_magang_id" value="Lokasi Magang" />
                                <select id="lokasi_magang_id" name="lokasi_magang_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                    @foreach ($lokasiMagangs as $lokasiMagang)
                                        <option value="{{ $lokasiMagang->id }}">{{ $lokasiMagang->nama }} - radius {{ $lokasiMagang->radius_meter }} m</option>
                                    @endforeach
                                </select>
                            </div>

                            <input type="hidden" id="latitude" name="latitude">
                            <input type="hidden" id="longitude" name="longitude">

                            <div class="rounded-md bg-gray-50 px-4 py-3 text-sm text-gray-700">
                                <div id="gps-status">Tekan tombol absensi untuk mengambil lokasi perangkat.</div>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <button type="submit" data-action="{{ route('mahasiswa.absensi.checkin') }}" class="rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white" @disabled($today?->jam_masuk)>
                                    Check In
                                </button>
                                <button type="submit" data-action="{{ route('mahasiswa.absensi.checkout') }}" class="rounded bg-indigo-700 px-4 py-2 text-sm font-medium text-white" @disabled(! $today?->jam_masuk || $today?->jam_keluar)>
                                    Check Out
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>

            <div class="mt-6 flex flex-wrap justify-end gap-2">
                <a href="{{ route('mahasiswa.absensi.print') }}" target="_blank" class="rounded border border-blue-700 px-4 py-2 text-sm font-semibold text-blue-700">Print Riwayat</a>
                <a href="{{ route('mahasiswa.absensi.export.pdf') }}" class="rounded bg-blue-700 px-4 py-2 text-sm font-semibold text-white">Export PDF</a>
            </div>

            <div class="mt-4 overflow-hidden bg-white shadow sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                        <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Masuk</th><th class="px-4 py-3">Keluar</th><th class="px-4 py-3">Jarak</th><th class="px-4 py-3">Status</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($absensis as $absensi)
                            <tr>
                                <td class="px-4 py-3">{{ $absensi->tanggal?->format('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $absensi->jam_masuk ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $absensi->jam_keluar ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $absensi->jarak !== null ? $absensi->jarak.' m' : '-' }}</td>
                                <td class="px-4 py-3">{{ $absensi->status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada riwayat absensi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $absensis->links() }}</div>
        </div>
    </div>

    <script>
        document.getElementById('absensi-form')?.addEventListener('submit', function (event) {
            event.preventDefault();

            const form = this;
            const button = event.submitter;
            const status = document.getElementById('gps-status');

            form.action = button.dataset.action;
            status.textContent = 'Mengambil lokasi perangkat...';

            navigator.geolocation.getCurrentPosition(function (position) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
                status.textContent = 'Lokasi terbaca. Mengirim absensi...';
                form.submit();
            }, function () {
                status.textContent = 'Lokasi tidak dapat dibaca. Aktifkan izin lokasi lalu coba lagi.';
            }, {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            });
        });
    </script>
</x-app-layout>

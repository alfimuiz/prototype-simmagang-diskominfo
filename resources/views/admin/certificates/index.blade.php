<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-slate-950">Certificate Center</h2></x-slot>
    <div class="space-y-6">
        @include('partials.flash')

        <section class="reveal-section relative overflow-hidden border border-blue-100 bg-white p-6 shadow-sm" data-pointer-surface>
            <div class="pointer-accent" aria-hidden="true"></div>
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <span class="inline-flex rounded bg-blue-50 px-3 py-1 text-xs font-semibold uppercase text-blue-700">Official certificate workflow</span>
                    <h3 class="mt-4 text-2xl font-semibold text-slate-950">Terbitkan sertifikat dari data tervalidasi.</h3>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Mahasiswa yang muncul sudah memiliki penempatan, laporan approved, dan nilai lengkap. Data sertifikat disimpan sebagai snapshot.</p>
                </div>
                <div class="grid grid-cols-3 gap-3 text-sm">
                    <div class="border border-slate-200 bg-slate-50 p-3"><div class="text-2xl font-semibold text-slate-950">{{ $eligibleMahasiswa->count() }}</div><div class="text-slate-500">Siap</div></div>
                    <div class="border border-slate-200 bg-slate-50 p-3"><div class="text-2xl font-semibold text-slate-950">{{ $certificates->total() }}</div><div class="text-slate-500">Terbit</div></div>
                    <div class="border border-slate-200 bg-slate-50 p-3"><div class="text-2xl font-semibold text-emerald-700">QR</div><div class="text-slate-500">Validasi</div></div>
                </div>
            </div>
        </section>

        <section class="grid gap-4 lg:grid-cols-2">
            @forelse ($eligibleMahasiswa as $mahasiswa)
                <form method="POST" action="{{ route('admin.certificates.store', $mahasiswa) }}" class="reveal-section group flex items-center justify-between gap-4 border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md">
                    @csrf
                    <div>
                        <div class="font-semibold text-slate-950">{{ $mahasiswa->user->name }}</div>
                        <div class="mt-1 text-sm text-slate-500">{{ $mahasiswa->nim }} - {{ $mahasiswa->prodi }}</div>
                    </div>
                    <button class="magnetic-action rounded bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-800">Generate</button>
                </form>
            @empty
                <div class="reveal-section border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500 lg:col-span-2">Belum ada mahasiswa yang memenuhi syarat sertifikat.</div>
            @endforelse
        </section>

        <section class="reveal-section overflow-hidden border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div><h3 class="font-semibold text-slate-950">Arsip Sertifikat</h3><p class="text-sm text-slate-500">Dokumen resmi dengan snapshot dan token verifikasi.</p></div>
            </div>
            <table class="min-w-full text-sm">
                <thead><tr><th>Mahasiswa</th><th>Nomor</th><th>Divisi</th><th>Nilai</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($certificates as $certificate)
                        <tr>
                            <td><div class="font-semibold text-slate-950">{{ $certificate->snapshot_nama }}</div><div class="text-slate-500">{{ $certificate->snapshot_nim }}</div></td>
                            <td>{{ $certificate->nomor_sertifikat }}</td>
                            <td>{{ $certificate->snapshot_divisi }}</td>
                            <td><span class="rounded bg-emerald-50 px-2 py-1 font-semibold text-emerald-700">{{ $certificate->snapshot_nilai_akhir }}</span></td>
                            <td><a class="font-semibold text-blue-700" href="{{ route('admin.certificates.show', $certificate) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-slate-500">Belum ada sertifikat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
        <div>{{ $certificates->links() }}</div>
    </div>
</x-app-layout>

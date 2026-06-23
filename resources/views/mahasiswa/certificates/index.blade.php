<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-slate-950">Sertifikat Saya</h2></x-slot>
    <div class="space-y-6">
        <section class="reveal-section border border-blue-100 bg-white p-6 shadow-sm">
            <span class="inline-flex rounded bg-blue-50 px-3 py-1 text-xs font-semibold uppercase text-blue-700">Certificate Center</span>
            <h3 class="mt-4 text-2xl font-semibold text-slate-950">Dokumen kelulusan magang Anda.</h3>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Sertifikat yang tersedia sudah memiliki snapshot data dan QR verification untuk validasi publik.</p>
        </section>

        <section class="grid gap-4 md:grid-cols-2">
            @forelse ($certificates as $certificate)
                <a href="{{ route('mahasiswa.certificates.show', $certificate) }}" class="reveal-section group border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md">
                    <div class="flex items-center justify-between gap-3">
                        <div class="rounded bg-emerald-50 px-3 py-1 text-xs font-semibold uppercase text-emerald-700">Verified</div>
                        <span class="text-xs text-slate-500">{{ $certificate->tanggal_terbit->format('d M Y') }}</span>
                    </div>
                    <h3 class="mt-5 font-semibold text-slate-950">{{ $certificate->nomor_sertifikat }}</h3>
                    <p class="mt-2 text-sm text-slate-500">{{ $certificate->snapshot_divisi }} · {{ $certificate->snapshot_periode_mulai->format('d M Y') }} - {{ $certificate->snapshot_periode_selesai->format('d M Y') }}</p>
                    <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                        <span class="text-sm font-semibold text-emerald-700">Nilai {{ $certificate->snapshot_nilai_akhir }}</span>
                        <span class="text-sm font-semibold text-blue-700 group-hover:translate-x-0.5">Detail →</span>
                    </div>
                </a>
            @empty
                <div class="reveal-section border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500 md:col-span-2">Sertifikat belum tersedia.</div>
            @endforelse
        </section>
        <div>{{ $certificates->links() }}</div>
    </div>
</x-app-layout>

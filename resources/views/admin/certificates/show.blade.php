<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-slate-950">Certificate Preview</h2></x-slot>
    <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
        <section class="reveal-section border border-blue-100 bg-white p-8 shadow-sm">
            @include('partials.flash')
            <div class="mx-auto max-w-2xl border-[10px] border-blue-800 p-8 text-center">
                <p class="text-xs font-semibold uppercase text-blue-700">SIMMAGANG Diskominfo</p>
                <h3 class="mt-5 text-3xl font-semibold text-slate-950">{{ $certificate->snapshot_nama }}</h3>
                <p class="mt-2 text-sm text-slate-500">{{ $certificate->snapshot_nim }} - {{ $certificate->snapshot_program_studi }}</p>
                <div class="mt-8 grid gap-3 text-left text-sm sm:grid-cols-2">
                    <div class="bg-slate-50 p-3"><dt class="text-slate-500">Nomor</dt><dd class="font-semibold">{{ $certificate->nomor_sertifikat }}</dd></div>
                    <div class="bg-slate-50 p-3"><dt class="text-slate-500">Divisi</dt><dd class="font-semibold">{{ $certificate->snapshot_divisi }}</dd></div>
                    <div class="bg-slate-50 p-3"><dt class="text-slate-500">Periode</dt><dd>{{ $certificate->snapshot_periode_mulai->format('d M Y') }} - {{ $certificate->snapshot_periode_selesai->format('d M Y') }}</dd></div>
                    <div class="bg-slate-50 p-3"><dt class="text-slate-500">Nilai</dt><dd class="font-semibold text-emerald-700">{{ $certificate->snapshot_nilai_akhir }}</dd></div>
                </div>
            </div>
        </section>
        <aside class="reveal-section space-y-4">
            <div class="border border-slate-200 bg-white p-5 shadow-sm">
                <div class="inline-flex rounded bg-emerald-50 px-3 py-1 text-xs font-semibold uppercase text-emerald-700">Verified QR Ready</div>
                <h3 class="mt-4 text-lg font-semibold text-slate-950">Dokumen siap dibagikan</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">PDF memuat QR menuju halaman verifikasi publik berbasis token unik.</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('admin.certificates.preview', $certificate) }}" class="rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Preview PDF</a>
                    <a href="{{ route('admin.certificates.download', $certificate) }}" class="rounded bg-blue-700 px-4 py-2 text-sm font-semibold text-white">Download</a>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.certificates.regenerate', $certificate) }}" class="border border-amber-200 bg-amber-50 p-5">
                @csrf
                @method('PATCH')
                <h4 class="font-semibold text-amber-950">Regenerate sertifikat</h4>
                <p class="mt-2 text-sm text-amber-800">Gunakan hanya jika dokumen perlu diterbitkan ulang dari data terbaru.</p>
                <button class="mt-4 rounded bg-amber-600 px-4 py-2 text-sm font-semibold text-white">Regenerate</button>
            </form>
        </aside>
    </div>
</x-app-layout>

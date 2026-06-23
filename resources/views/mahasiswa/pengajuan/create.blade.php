<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Form Pengajuan Magang</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('mahasiswa.pengajuan.store') }}" enctype="multipart/form-data" class="bg-white p-6 shadow sm:rounded-lg">
            @csrf
            <div class="grid gap-4">
                <div><x-input-label for="periode_id" value="Periode Aktif" /><select id="periode_id" name="periode_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required><option value="">Pilih periode</option>@foreach ($periodes as $periode)<option value="{{ $periode->id }}" @selected(old('periode_id') == $periode->id)>{{ $periode->nama_periode }}</option>@endforeach</select><x-input-error :messages="$errors->get('periode_id')" class="mt-2" /></div>
                <div><x-input-label for="divisi_id" value="Divisi" /><select id="divisi_id" name="divisi_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required><option value="">Pilih divisi</option>@foreach ($divisis as $divisi)<option value="{{ $divisi->id }}" @selected(old('divisi_id') == $divisi->id)>{{ $divisi->nama_divisi }} (Kuota {{ $divisi->kuota }})</option>@endforeach</select><x-input-error :messages="$errors->get('divisi_id')" class="mt-2" /></div>
                <div><x-input-label for="surat_pengantar" value="Surat Pengantar" /><input id="surat_pengantar" name="surat_pengantar" type="file" class="mt-1 block w-full text-sm" required><x-input-error :messages="$errors->get('surat_pengantar')" class="mt-2" /></div>
                <div><x-input-label for="cv" value="CV" /><input id="cv" name="cv" type="file" class="mt-1 block w-full text-sm" required><x-input-error :messages="$errors->get('cv')" class="mt-2" /></div>
                <div><x-input-label for="keterangan" value="Keterangan" /><textarea id="keterangan" name="keterangan" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('keterangan') }}</textarea><x-input-error :messages="$errors->get('keterangan')" class="mt-2" /></div>
            </div>
            <div class="mt-6 flex items-center gap-3"><x-primary-button>Kirim Pengajuan</x-primary-button><a href="{{ route('mahasiswa.pengajuan.index') }}" class="text-sm text-gray-600">Batal</a></div>
        </form>
    </div></div>
</x-app-layout>

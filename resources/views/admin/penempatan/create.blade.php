<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Buat Penempatan</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="mb-4 rounded bg-white p-4 shadow sm:rounded-lg">
            <div class="font-medium text-gray-900">{{ $pengajuan->mahasiswa->user->name }} - {{ $pengajuan->mahasiswa->nim }}</div>
            <div class="text-sm text-gray-600">{{ $pengajuan->divisi->nama_divisi }} / {{ $pengajuan->periode->nama_periode }}</div>
        </div>
        <form method="POST" action="{{ route('admin.penempatan.store', $pengajuan) }}" class="bg-white p-6 shadow sm:rounded-lg">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2"><x-input-label for="dosen_pembimbing_id" value="Dosen Pembimbing" /><select id="dosen_pembimbing_id" name="dosen_pembimbing_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required><option value="">Pilih dosen</option>@foreach ($dosenPembimbings as $dosen)<option value="{{ $dosen->id }}" @selected(old('dosen_pembimbing_id') == $dosen->id)>{{ $dosen->user->name }} - {{ $dosen->nidn }}</option>@endforeach</select><x-input-error :messages="$errors->get('dosen_pembimbing_id')" class="mt-2" /></div>
                <div class="sm:col-span-2"><x-input-label for="pembimbing_lapangan_id" value="Pembimbing Lapangan" /><select id="pembimbing_lapangan_id" name="pembimbing_lapangan_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required><option value="">Pilih pembimbing</option>@foreach ($pembimbingLapangans as $pembimbing)<option value="{{ $pembimbing->id }}" @selected(old('pembimbing_lapangan_id') == $pembimbing->id)>{{ $pembimbing->user->name }} - {{ $pembimbing->nip }}</option>@endforeach</select><x-input-error :messages="$errors->get('pembimbing_lapangan_id')" class="mt-2" /></div>
                <div><x-input-label for="start_date" value="Tanggal Mulai" /><x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date')" required /><x-input-error :messages="$errors->get('start_date')" class="mt-2" /></div>
                <div><x-input-label for="end_date" value="Tanggal Selesai" /><x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date')" required /><x-input-error :messages="$errors->get('end_date')" class="mt-2" /></div>
            </div>
            <div class="mt-6 flex items-center gap-3"><x-primary-button>Simpan</x-primary-button><a href="{{ route('admin.pengajuan.index') }}" class="text-sm text-gray-600">Batal</a></div>
        </form>
    </div></div>
</x-app-layout>

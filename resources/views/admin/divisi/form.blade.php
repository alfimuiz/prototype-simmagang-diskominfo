@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <x-input-label for="nama_divisi" value="Nama Divisi" />
        <x-text-input id="nama_divisi" name="nama_divisi" class="mt-1 block w-full" :value="old('nama_divisi', $divisi->nama_divisi)" required />
        <x-input-error :messages="$errors->get('nama_divisi')" class="mt-2" />
    </div>
    <div class="sm:col-span-2">
        <x-input-label for="deskripsi" value="Deskripsi" />
        <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('deskripsi', $divisi->deskripsi) }}</textarea>
        <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="kuota" value="Kuota" />
        <x-text-input id="kuota" type="number" min="0" name="kuota" class="mt-1 block w-full" :value="old('kuota', $divisi->kuota ?? 0)" required />
        <x-input-error :messages="$errors->get('kuota')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @foreach (['active' => 'Aktif', 'inactive' => 'Nonaktif'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $divisi->status ?? 'active') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>
</div>
<div class="mt-6 flex items-center gap-3">
    <x-primary-button>Simpan</x-primary-button>
    <a href="{{ route('admin.divisi.index') }}" class="text-sm text-gray-600">Batal</a>
</div>

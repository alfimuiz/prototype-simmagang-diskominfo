@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2"><x-input-label for="nama" value="Nama Lokasi" /><x-text-input id="nama" name="nama" class="mt-1 block w-full" :value="old('nama', $lokasiMagang->nama)" required /><x-input-error :messages="$errors->get('nama')" class="mt-2" /></div>
    <div><x-input-label for="latitude" value="Latitude" /><x-text-input id="latitude" name="latitude" class="mt-1 block w-full" :value="old('latitude', $lokasiMagang->latitude)" required /><x-input-error :messages="$errors->get('latitude')" class="mt-2" /></div>
    <div><x-input-label for="longitude" value="Longitude" /><x-text-input id="longitude" name="longitude" class="mt-1 block w-full" :value="old('longitude', $lokasiMagang->longitude)" required /><x-input-error :messages="$errors->get('longitude')" class="mt-2" /></div>
    <div><x-input-label for="radius_meter" value="Radius Meter" /><x-text-input id="radius_meter" type="number" min="1" name="radius_meter" class="mt-1 block w-full" :value="old('radius_meter', $lokasiMagang->radius_meter)" required /><x-input-error :messages="$errors->get('radius_meter')" class="mt-2" /></div>
</div>
<div class="mt-6 flex items-center gap-3"><x-primary-button>Simpan</x-primary-button><a href="{{ route('admin.lokasi-magang.index') }}" class="text-sm text-gray-600">Batal</a></div>

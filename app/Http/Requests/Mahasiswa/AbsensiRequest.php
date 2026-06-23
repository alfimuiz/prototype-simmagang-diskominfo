<?php

namespace App\Http\Requests\Mahasiswa;

use App\Models\Absensi;
use Illuminate\Foundation\Http\FormRequest;

class AbsensiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can($this->routeIs('mahasiswa.absensi.checkout') ? 'checkOut' : 'checkIn', Absensi::class);
    }

    public function rules(): array
    {
        return [
            'lokasi_magang_id' => ['required', 'exists:lokasi_magangs,id'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ];
    }
}

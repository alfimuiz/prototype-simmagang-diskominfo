<?php

namespace App\Http\Requests\Mahasiswa;

use App\Models\PengajuanMagang;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PengajuanMagangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', PengajuanMagang::class);
    }

    public function rules(): array
    {
        return [
            'periode_id' => ['required', Rule::exists('periodes', 'id')->where('status', 'active')],
            'divisi_id' => ['required', Rule::exists('divisis', 'id')->where('status', 'active')],
            'surat_pengantar' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'cv' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}

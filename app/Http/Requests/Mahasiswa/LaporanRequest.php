<?php

namespace App\Http\Requests\Mahasiswa;

use App\Models\Laporan;
use Illuminate\Foundation\Http\FormRequest;

class LaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Laporan::class);
    }

    public function rules(): array
    {
        return [
            'file_pdf' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use App\Models\PengajuanMagang;
use Illuminate\Foundation\Http\FormRequest;

class RejectPengajuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('reject', PengajuanMagang::class);
    }

    public function rules(): array
    {
        return [
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use App\Models\LokasiMagang;
use Illuminate\Foundation\Http\FormRequest;

class LokasiMagangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', LokasiMagang::class)
            || $this->user()->can('update', LokasiMagang::class);
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meter' => ['required', 'integer', 'min:1'],
        ];
    }
}

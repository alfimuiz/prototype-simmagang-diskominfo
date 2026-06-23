<?php

namespace App\Http\Requests\Admin;

use App\Models\Divisi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DivisiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Divisi::class)
            || $this->user()->can('update', Divisi::class);
    }

    public function rules(): array
    {
        return [
            'nama_divisi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'kuota' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}

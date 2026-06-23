<?php

namespace App\Http\Requests\Admin;

use App\Models\Periode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PeriodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Periode::class)
            || $this->user()->can('update', Periode::class);
    }

    public function rules(): array
    {
        return [
            'nama_periode' => ['required', 'string', 'max:255'],
            'tahun' => ['required', 'integer', 'digits:4'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}

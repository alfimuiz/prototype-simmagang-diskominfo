<?php

namespace App\Http\Requests\Admin;

use App\Models\PenempatanMagang;
use Illuminate\Foundation\Http\FormRequest;

class PenempatanMagangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', PenempatanMagang::class);
    }

    public function rules(): array
    {
        return [
            'dosen_pembimbing_id' => ['required', 'exists:dosen_pembimbing,id'],
            'pembimbing_lapangan_id' => ['required', 'exists:pembimbing_lapangan,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ];
    }
}

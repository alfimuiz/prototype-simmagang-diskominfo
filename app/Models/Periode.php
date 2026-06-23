<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Periode extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_periode',
        'tahun',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function pengajuanMagangs(): HasMany
    {
        return $this->hasMany(PengajuanMagang::class);
    }
}

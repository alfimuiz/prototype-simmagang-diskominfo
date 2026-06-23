<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Divisi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_divisi',
        'deskripsi',
        'kuota',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'kuota' => 'integer',
        ];
    }

    public function pembimbingLapangan(): HasMany
    {
        return $this->hasMany(PembimbingLapangan::class);
    }

    public function pengajuanMagangs(): HasMany
    {
        return $this->hasMany(PengajuanMagang::class);
    }

    public function penempatanMagangs(): HasMany
    {
        return $this->hasMany(PenempatanMagang::class);
    }
}

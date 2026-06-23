<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PenempatanMagang extends Model
{
    use HasFactory;

    protected $fillable = [
        'mahasiswa_id',
        'divisi_id',
        'dosen_pembimbing_id',
        'pembimbing_lapangan_id',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class);
    }

    public function dosenPembimbing(): BelongsTo
    {
        return $this->belongsTo(DosenPembimbing::class);
    }

    public function pembimbingLapangan(): BelongsTo
    {
        return $this->belongsTo(PembimbingLapangan::class);
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class, 'penempatan_id');
    }
}

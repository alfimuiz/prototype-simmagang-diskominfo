<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PembimbingLapangan extends Model
{
    use HasFactory;

    protected $table = 'pembimbing_lapangan';

    protected $fillable = [
        'user_id',
        'nip',
        'jabatan',
        'divisi_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class);
    }

    public function penempatanMagangs(): HasMany
    {
        return $this->hasMany(PenempatanMagang::class);
    }
}

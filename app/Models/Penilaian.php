<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penilaian extends Model
{
    use HasFactory;

    protected $table = 'penilaians';

    protected $fillable = [
        'mahasiswa_id',
        'nilai_dosen',
        'nilai_pembimbing',
        'nilai_akhir',
    ];

    protected function casts(): array
    {
        return [
            'nilai_dosen' => 'integer',
            'nilai_pembimbing' => 'integer',
            'nilai_akhir' => 'decimal:2',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'mahasiswa_id',
        'penempatan_id',
        'nomor_sertifikat',
        'snapshot_nama',
        'snapshot_nim',
        'snapshot_program_studi',
        'snapshot_divisi',
        'snapshot_periode_mulai',
        'snapshot_periode_selesai',
        'snapshot_nilai_akhir',
        'tanggal_terbit',
        'file_path',
        'status',
        'verification_token',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
            'snapshot_periode_mulai' => 'date',
            'snapshot_periode_selesai' => 'date',
            'snapshot_nilai_akhir' => 'decimal:2',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function penempatan(): BelongsTo
    {
        return $this->belongsTo(PenempatanMagang::class, 'penempatan_id');
    }
}

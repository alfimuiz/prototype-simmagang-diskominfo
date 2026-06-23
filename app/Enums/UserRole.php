<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Mahasiswa = 'mahasiswa';
    case DosenPembimbing = 'dosen_pembimbing';
    case PembimbingLapangan = 'pembimbing_lapangan';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

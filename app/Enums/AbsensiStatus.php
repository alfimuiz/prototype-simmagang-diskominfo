<?php

namespace App\Enums;

enum AbsensiStatus: string
{
    case Hadir = 'hadir';
    case Pulang = 'pulang';
    case Ditolak = 'ditolak';
}

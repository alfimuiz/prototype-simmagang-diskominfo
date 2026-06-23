<?php

namespace App\Enums;

enum PengajuanStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
}

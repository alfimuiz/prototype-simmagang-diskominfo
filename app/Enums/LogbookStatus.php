<?php

namespace App\Enums;

enum LogbookStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
}

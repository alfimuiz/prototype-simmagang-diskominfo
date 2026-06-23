<?php

namespace App\Enums;

enum PenempatanStatus: string
{
    case Active = 'active';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}

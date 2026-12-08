<?php

namespace App\Enums;

enum DocumentStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public static function options(): array
    {
        return ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'];
    }
}

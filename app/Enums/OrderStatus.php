<?php

namespace App\Enums;

enum OrderStatus
{
    case Unpaid;
    case Paid;
    case Rejected;
    case Cancelled;

    public static function values(): array
    {
        return array_map(
            fn(self $case) => $case->name,
            self::cases()
        );
    }
}
<?php

namespace App\Enums;

enum UserPaymentMethod: int
{
    case Credit = 1;

    public function label(): string
    {
        return match ($this) {
            self::Credit => 'クレジット',
        };
    }
}

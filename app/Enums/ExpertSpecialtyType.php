<?php

namespace App\Enums;

enum ExpertSpecialtyType: int
{
    case TrademarkOnly = 1;
    case MultiField = 2;

    public function label(): string
    {
        return match ($this) {
            self::TrademarkOnly => '商標専業',
            self::MultiField => '他分野併業',
        };
    }
}

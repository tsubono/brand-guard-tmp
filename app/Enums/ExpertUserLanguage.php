<?php

namespace App\Enums;

enum ExpertUserLanguage: int
{
    case Japanese = 1;
    case English = 2;
    case Chinese = 3;

    public function label(): string
    {
        return match ($this) {
            self::Japanese => '日本語',
            self::English => '英語',
            self::Chinese => '中国語',
        };
    }
}

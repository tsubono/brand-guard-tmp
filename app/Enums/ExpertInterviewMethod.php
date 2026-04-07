<?php

namespace App\Enums;

enum ExpertInterviewMethod: int
{
    case Online = 1;
    case InPerson = 2;

    public function label(): string
    {
        return match ($this) {
            self::Online => 'オンライン',
            self::InPerson => '対面',
        };
    }
}

<?php

namespace App\Enums;

enum UserIdentityFileType: int
{
    case Photo = 1;
    case IdDocument = 2;

    public function label(): string
    {
        return match ($this) {
            self::Photo => '顔写真',
            self::IdDocument => '身分証',
        };
    }
}

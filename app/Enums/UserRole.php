<?php

namespace App\Enums;

enum UserRole: int
{
    case Admin = 1;
    case Editor = 2;
    case Viewer = 3;

    public function label(): string
    {
        return match ($this) {
            self::Admin => '管理者',
            self::Editor => '編集者',
            self::Viewer => '閲覧者',
        };
    }
}

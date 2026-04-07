<?php

namespace App\Enums;

enum ChatMessageUserType: int
{
    case Users = 1;
    case ExpertUsers = 2;
    case AdminUsers = 3;

    public function label(): string
    {
        return match ($this) {
            self::Users => 'users',
            self::ExpertUsers => 'expert_users',
            self::AdminUsers => 'admin_users',
        };
    }
}

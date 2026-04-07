<?php

namespace App\Enums;

enum ApplicationStatus: int
{
    case New = 1;
    case InProgress = 2;
    case Completed = 3;

    public function label(): string
    {
        return match ($this) {
            self::New => '新規申し込み',
            self::InProgress => '進行中',
            self::Completed => '完了',
        };
    }

    /**
     * 管理画面など Bootstrap 5 用バッジクラス（背景＋文字色）
     */
    public function adminBadgeClass(): string
    {
        return match ($this) {
            self::New => 'bg-secondary text-white',
            self::InProgress => 'bg-info text-white',
            self::Completed => 'bg-success text-white',
        };
    }
}

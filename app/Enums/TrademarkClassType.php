<?php

namespace App\Enums;

enum TrademarkClassType: int
{
    case Goods = 1;   // 商品
    case Services = 2; // サービス

    public function label(): string
    {
        return match ($this) {
            self::Goods => '商品',
            self::Services => 'サービス',
        };
    }
}

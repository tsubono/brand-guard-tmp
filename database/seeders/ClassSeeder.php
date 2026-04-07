<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\TrademarkClass;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => '第1類', 'description' => '工業用、科学用又は農業用の化学品等', 'order' => 1],
            ['name' => '第2類', 'description' => '塗料、染料等', 'order' => 2],
            ['name' => '第3類', 'description' => '化粧品、洗剤等', 'order' => 3],
            ['name' => '第5類', 'description' => '医薬品、栄養剤等', 'order' => 5],
            ['name' => '第9類', 'description' => '電子計算機、ソフトウェア等', 'order' => 9],
            ['name' => '第35類', 'description' => '広告、小売等', 'order' => 35],
            ['name' => '第41類', 'description' => '教育、娯楽等', 'order' => 41],
            ['name' => '第42類', 'description' => '技術提供、ソフトウェア開発等', 'order' => 42],
        ];

        foreach ($items as $item) {
            $class = TrademarkClass::firstOrCreate(
                ['name' => $item['name']],
                $item
            );
            Product::firstOrCreate(
                ['trademark_class_id' => $class->id, 'name' => null],
                ['order' => 0]
            );
        }
    }
}

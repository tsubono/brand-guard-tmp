<?php

namespace Database\Seeders;

use App\Enums\TrademarkClassType;
use App\Models\TrademarkClass;
use Database\Seeders\Support\TrademarkClassificationSheetCsv;
use Illuminate\Database\Seeder;

class TrademarkClassSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/trademark_classification_search_sheet1.csv');
        $rows = TrademarkClassificationSheetCsv::parseFile($path);

        if ($rows === []) {
            $this->command?->error('CSV が読めません: '.$path);

            return;
        }

        $byOrder = [];
        foreach ($rows as $row) {
            $order = $row['class_order'];
            if (! isset($byOrder[$order])) {
                $byOrder[$order] = $row['class_description'];
            }
        }

        ksort($byOrder, SORT_NUMERIC);

        foreach ($byOrder as $order => $name) {
            $type = $order <= 34 ? TrademarkClassType::Goods : TrademarkClassType::Services;
            TrademarkClass::updateOrCreate(
                ['order' => $order],
                [
                    'name' => $name,
                    'description' => null,
                    'order' => $order,
                    'type' => $type,
                ]
            );
        }
    }
}

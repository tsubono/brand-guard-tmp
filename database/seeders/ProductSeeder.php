<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\TrademarkClass;
use Database\Seeders\Support\TrademarkClassificationSheetCsv;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/trademark_classification_search_sheet1.csv');
        $rows = TrademarkClassificationSheetCsv::parseFile($path);

        if ($rows === []) {
            $this->command?->error('CSV が読めません: '.$path);

            return;
        }

        $classes = TrademarkClass::query()
            ->orderBy('order')
            ->get()
            ->keyBy('order');

        $keptIds = [];

        foreach ($rows as $row) {
            $trademarkClass = $classes->get($row['class_order']);
            if (! $trademarkClass) {
                continue;
            }

            $product = Product::withTrashed()->updateOrCreate(
                [
                    'trademark_class_id' => $trademarkClass->id,
                    'name' => $row['word_ja'],
                    'name_en' => $row['word_en'],
                ],
                [
                    'order' => $row['weight'],
                    'deleted_at' => null,
                ]
            );
            $keptIds[] = $product->id;
        }

        Product::query()
            ->whereIn('trademark_class_id', $classes->pluck('id'))
            ->whereNotIn('id', $keptIds)
            ->whereDoesntHave('applications')
            ->delete();
    }
}

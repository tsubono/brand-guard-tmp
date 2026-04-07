<?php

namespace Database\Seeders\Support;

/**
 * database/data/trademark_classification_search_sheet1.csv 用パーサー。
 * 英語列にカンマが含まれる行は、末尾の数値「重み」より手前を結合して name_en とする。
 */
final class TrademarkClassificationSheetCsv
{
    /**
     * @return list<array{
     *     class_order: int,
     *     class_description: string,
     *     word_ja: string,
     *     word_en: string,
     *     weight: int
     * }>
     */
    public static function parseFile(string $absolutePath): array
    {
        if (! is_file($absolutePath)) {
            return [];
        }

        $lines = file($absolutePath, FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            return [];
        }

        $out = [];
        foreach ($lines as $i => $line) {
            if ($i === 0) {
                continue;
            }
            $row = self::parseRow($line);
            if ($row !== null) {
                $out[] = $row;
            }
        }

        return $out;
    }

    /**
     * @return array{
     *     class_order: int,
     *     class_description: string,
     *     word_ja: string,
     *     word_en: string,
     *     weight: int
     * }|null
     */
    public static function parseRow(string $line): ?array
    {
        /** @var list<string> $cells */
        $cells = str_getcsv($line);
        $cells = array_map(static fn (string $c): string => trim($c), $cells);

        while ($cells !== [] && end($cells) === '') {
            array_pop($cells);
        }

        if (count($cells) < 5) {
            return null;
        }

        $weightStr = array_pop($cells);
        if (! is_numeric($weightStr)) {
            return null;
        }

        $weight = (int) $weightStr;
        $classLabel = $cells[0] ?? '';

        if (! preg_match('/第(\d+)類/u', $classLabel, $m)) {
            return null;
        }

        $classOrder = (int) $m[1];
        $classDescription = (string) ($cells[1] ?? '');
        $wordJa = (string) ($cells[2] ?? '');
        $wordEnParts = array_slice($cells, 3);
        $wordEn = implode(', ', $wordEnParts);

        return [
            'class_order' => $classOrder,
            'class_description' => $classDescription,
            'word_ja' => $wordJa,
            'word_en' => $wordEn,
            'weight' => $weight,
        ];
    }
}

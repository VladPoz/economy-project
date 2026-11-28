<?php

namespace App\Support;

class CellReference
{
    /**
     * Convert a zero-based column index into a spreadsheet letter (0 => A, 26 => AA).
     */
    public static function letter(int $index): string
    {
        $letter = '';

        for ($i = $index + 1; $i > 0; $i = intdiv($i - 1, 26)) {
            $letter = chr(65 + ($i - 1) % 26).$letter;
        }

        return $letter;
    }

    /**
     * Convert a spreadsheet letter into a zero-based column index (A => 0, AA => 26).
     */
    public static function index(string $letters): int
    {
        $letters = strtoupper($letters);
        $index = 0;

        foreach (str_split($letters) as $char) {
            $index = $index * 26 + (ord($char) - 64);
        }

        return $index - 1;
    }

    /**
     * @return array{0:int,1:int}|null [column, row] zero-based pair
     */
    public static function parse(string $reference): ?array
    {
        if (! preg_match('/^([A-Za-z]+)([1-9][0-9]*)$/', trim($reference), $matches)) {
            return null;
        }

        return [self::index($matches[1]), (int) $matches[2] - 1];
    }
}

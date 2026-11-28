<?php

namespace App\Support;

class NumberFormat
{
    public const CURRENCIES = [
        'KZT' => '₸',
        'RUB' => '₽',
        'USD' => '$',
        'EUR' => '€',
    ];

    public static function separators(?string $locale = null): array
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' ? [',', '.'] : [' ', ','];
    }

    public static function number(float|int|null $value, ?string $locale = null, int $decimals = 2, bool $trim = true): string
    {
        if ($value === null) {
            return '·';
        }

        [$thousands, $decimal] = self::separators($locale);

        $formatted = number_format((float) $value, $decimals, $decimal, $thousands);

        if ($trim && $decimals > 0) {
            $formatted = rtrim(rtrim($formatted, '0'), $decimal);
        }

        return $formatted;
    }

    public static function currency(float|int|null $value, string $currency = 'KZT', ?string $locale = null, int $decimals = 2): string
    {
        if ($value === null) {
            return '·';
        }

        $symbol = self::CURRENCIES[$currency] ?? $currency;
        $number = self::number($value, $locale, $decimals);

        return $locale === 'en' ? $symbol.$number : $number.' '.$symbol;
    }

    public static function percent(float|int|null $value, ?string $locale = null, int $decimals = 1): string
    {
        if ($value === null) {
            return '·';
        }

        return self::number($value, $locale, $decimals).'%';
    }

    public static function compact(float|int|null $value, ?string $locale = null): string
    {
        if ($value === null) {
            return '·';
        }

        $abs = abs((float) $value);
        [$thousands, $decimal] = self::separators($locale);

        $units = [
            [1_000_000_000, 'B'],
            [1_000_000, 'M'],
            [1_000, 'K'],
        ];

        foreach ($units as [$limit, $suffix]) {
            if ($abs >= $limit) {
                $formatted = number_format((float) $value / $limit, 1, $decimal, $thousands);

                return rtrim(rtrim($formatted, '0'), $decimal).$suffix;
            }
        }

        return self::number($value, $locale, 0);
    }
}

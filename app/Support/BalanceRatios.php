<?php

namespace App\Support;

class BalanceRatios
{
    /**
     * Input groups in the order they appear in the form.
     *
     * @var array<string, array<int, string>>
     */
    public const INPUT_GROUPS = [
        'assets' => [
            'non_current_assets',
            'current_assets',
            'inventories',
            'cash',
            'short_term_investments',
            'average_current_assets',
            'average_assets',
            'balance_currency',
        ],
        'liabilities' => [
            'long_term_liabilities',
            'short_term_liabilities',
            'borrowed_capital',
        ],
        'equity' => [
            'equity',
            'retained_earnings',
        ],
        'performance' => [
            'revenue',
            'profit_before_tax',
            'working_capital',
        ],
    ];

    /**
     * Computed ratios grouped for display.
     *
     * @var array<string, array<int, string>>
     */
    public const RATIO_GROUPS = [
        'liquidity' => [
            'current_ratio',
            'quick_ratio',
            'absolute_liquidity_ratio',
        ],
        'stability' => [
            'own_working_capital',
            'autonomy_ratio',
            'financial_dependency_ratio',
            'debt_to_equity_ratio',
            'equity_maneuverability_ratio',
        ],
        'turnover' => [
            'asset_turnover',
            'current_asset_turnover',
            'working_capital_turnover_period',
        ],
        'structure' => [
            'short_term_liabilities_share',
            'long_term_liabilities_share',
        ],
        'risk' => [
            'bankruptcy_risk_score',
        ],
    ];

    /**
     * @var array<string, string>
     */
    public const UNITS = [
        'current_ratio' => 'ratio',
        'quick_ratio' => 'ratio',
        'absolute_liquidity_ratio' => 'ratio',
        'own_working_capital' => 'currency',
        'autonomy_ratio' => 'ratio',
        'financial_dependency_ratio' => 'ratio',
        'debt_to_equity_ratio' => 'ratio',
        'equity_maneuverability_ratio' => 'ratio',
        'asset_turnover' => 'ratio',
        'current_asset_turnover' => 'ratio',
        'working_capital_turnover_period' => 'days',
        'short_term_liabilities_share' => 'percent',
        'long_term_liabilities_share' => 'percent',
        'bankruptcy_risk_score' => 'score',
    ];

    /**
     * @return array<int, string>
     */
    public static function inputKeys(): array
    {
        return array_merge(...array_values(self::INPUT_GROUPS));
    }

    /**
     * @param  array<string, mixed>  $inputs
     * @return array{values: array<string, float|null>, zone: string|null}
     */
    public static function calculate(array $inputs): array
    {
        $value = static function (string $key) use ($inputs): ?float {
            $raw = $inputs[$key] ?? null;

            if ($raw === null || $raw === '' || ! is_numeric($raw)) {
                return null;
            }

            return (float) $raw;
        };

        $divide = static function (?float $numerator, ?float $denominator): ?float {
            if ($numerator === null || $denominator === null || $denominator == 0.0) {
                return null;
            }

            return $numerator / $denominator;
        };

        $borrowedCapital = $value('borrowed_capital');
        $equity = $value('equity');
        $revenue = $value('revenue');
        $averageCurrentAssets = $value('average_current_assets');
        $currentAssets = $value('current_assets');
        $longTermLiabilities = $value('long_term_liabilities');
        $shortTermLiabilities = $value('short_term_liabilities');
        $inventories = $value('inventories');
        $cash = $value('cash');
        $shortTermInvestments = $value('short_term_investments');
        $balanceCurrency = $value('balance_currency');
        $averageAssets = $value('average_assets');
        $workingCapital = $value('working_capital');
        $retainedEarnings = $value('retained_earnings');
        $profitBeforeTax = $value('profit_before_tax');

        $ownWorkingCapital = ($currentAssets === null || $shortTermLiabilities === null)
            ? null
            : $currentAssets - $shortTermLiabilities;

        $quickAssets = ($currentAssets === null || $inventories === null)
            ? null
            : $currentAssets - $inventories;

        $liquidAssets = ($cash === null || $shortTermInvestments === null)
            ? null
            : $cash + $shortTermInvestments;

        $currentAssetTurnover = $divide($revenue, $averageCurrentAssets);

        $altman = static function () use (
            $workingCapital,
            $retainedEarnings,
            $profitBeforeTax,
            $balanceCurrency,
            $equity,
            $borrowedCapital,
            $revenue,
            $divide
        ): ?float {
            $x1 = $divide($workingCapital, $balanceCurrency);
            $x2 = $divide($retainedEarnings, $balanceCurrency);
            $x3 = $divide($profitBeforeTax, $balanceCurrency);
            $x4 = $divide($equity, $borrowedCapital);
            $x5 = $divide($revenue, $balanceCurrency);

            if ($x1 === null || $x2 === null || $x3 === null || $x4 === null || $x5 === null) {
                return null;
            }

            return 0.717 * $x1
                + 0.847 * $x2
                + 3.107 * $x3
                + 0.420 * $x4
                + 0.998 * $x5;
        };

        $bankruptcyScore = $altman();

        $values = [
            'current_ratio' => $divide($currentAssets, $shortTermLiabilities),
            'quick_ratio' => $divide($quickAssets, $shortTermLiabilities),
            'absolute_liquidity_ratio' => $divide($liquidAssets, $shortTermLiabilities),
            'own_working_capital' => $ownWorkingCapital,
            'autonomy_ratio' => $divide($equity, $balanceCurrency),
            'financial_dependency_ratio' => $divide($borrowedCapital, $balanceCurrency),
            'debt_to_equity_ratio' => $divide($borrowedCapital, $equity),
            'equity_maneuverability_ratio' => $divide($ownWorkingCapital, $equity),
            'asset_turnover' => $divide($revenue, $averageAssets),
            'current_asset_turnover' => $currentAssetTurnover,
            'working_capital_turnover_period' => $divide(360.0, $currentAssetTurnover),
            'short_term_liabilities_share' => self::share($shortTermLiabilities, $borrowedCapital),
            'long_term_liabilities_share' => self::share($longTermLiabilities, $borrowedCapital),
            'bankruptcy_risk_score' => $bankruptcyScore,
        ];

        $zone = match (true) {
            $bankruptcyScore === null => null,
            $bankruptcyScore < 1.23 => 'high',
            $bankruptcyScore <= 2.9 => 'grey',
            default => 'low',
        };

        return ['values' => $values, 'zone' => $zone];
    }

    public static function format(?float $value, string $ratio, string $currency, ?string $locale = null): string
    {
        if ($value === null) {
            return '·';
        }

        return match (self::UNITS[$ratio] ?? 'ratio') {
            'currency' => NumberFormat::currency($value, $currency, $locale, 2),
            'percent' => NumberFormat::percent($value, $locale, 1),
            'days' => NumberFormat::number($value, $locale, 0).' '.__('balance.units.days'),
            'score' => NumberFormat::number($value, $locale, 2),
            default => NumberFormat::number($value, $locale, 2),
        };
    }

    private static function share(?float $part, ?float $total): ?float
    {
        if ($part === null || $total === null || $total == 0.0) {
            return null;
        }

        return $part / $total * 100;
    }
}

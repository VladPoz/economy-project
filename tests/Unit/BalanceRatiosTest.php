<?php

namespace Tests\Unit;

use App\Support\BalanceRatios;
use PHPUnit\Framework\TestCase;

class BalanceRatiosTest extends TestCase
{
    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function inputs(array $overrides = []): array
    {
        return array_merge([
            'non_current_assets' => 400,
            'current_assets' => 600,
            'inventories' => 150,
            'cash' => 90,
            'short_term_investments' => 30,
            'average_current_assets' => 500,
            'average_assets' => 950,
            'balance_currency' => 1000,
            'long_term_liabilities' => 250,
            'short_term_liabilities' => 200,
            'borrowed_capital' => 450,
            'equity' => 550,
            'retained_earnings' => 120,
            'revenue' => 1200,
            'profit_before_tax' => 180,
            'working_capital' => 400,
        ], $overrides);
    }

    public function test_it_calculates_all_ratios_from_balance_inputs(): void
    {
        $result = BalanceRatios::calculate($this->inputs());
        $values = $result['values'];

        $this->assertEqualsWithDelta(3.0, $values['current_ratio'], 0.0001);
        $this->assertEqualsWithDelta(2.25, $values['quick_ratio'], 0.0001);
        $this->assertEqualsWithDelta(0.6, $values['absolute_liquidity_ratio'], 0.0001);
        $this->assertEqualsWithDelta(400.0, $values['own_working_capital'], 0.0001);
        $this->assertEqualsWithDelta(0.55, $values['autonomy_ratio'], 0.0001);
        $this->assertEqualsWithDelta(0.45, $values['financial_dependency_ratio'], 0.0001);
        $this->assertEqualsWithDelta(450 / 550, $values['debt_to_equity_ratio'], 0.0001);
        $this->assertEqualsWithDelta(400 / 550, $values['equity_maneuverability_ratio'], 0.0001);
        $this->assertEqualsWithDelta(1200 / 950, $values['asset_turnover'], 0.0001);
        $this->assertEqualsWithDelta(2.4, $values['current_asset_turnover'], 0.0001);
        $this->assertEqualsWithDelta(150.0, $values['working_capital_turnover_period'], 0.0001);
        $this->assertEqualsWithDelta(200 / 450 * 100, $values['short_term_liabilities_share'], 0.0001);
        $this->assertEqualsWithDelta(250 / 450 * 100, $values['long_term_liabilities_share'], 0.0001);
        $this->assertEqualsWithDelta(2.658633, $values['bankruptcy_risk_score'], 0.0001);
        $this->assertSame('grey', $result['zone']);
    }

    public function test_zero_denominators_return_null_instead_of_infinity(): void
    {
        $result = BalanceRatios::calculate([
            'current_assets' => 100,
            'inventories' => 20,
            'cash' => 10,
            'short_term_investments' => 5,
            'short_term_liabilities' => 0,
            'equity' => 0,
            'balance_currency' => 0,
            'average_assets' => 0,
            'average_current_assets' => 0,
            'borrowed_capital' => 0,
            'revenue' => 0,
            'retained_earnings' => 0,
            'profit_before_tax' => 0,
            'working_capital' => 0,
            'long_term_liabilities' => 0,
        ]);

        $values = $result['values'];

        $this->assertNull($values['current_ratio']);
        $this->assertNull($values['quick_ratio']);
        $this->assertNull($values['absolute_liquidity_ratio']);
        $this->assertNull($values['autonomy_ratio']);
        $this->assertNull($values['financial_dependency_ratio']);
        $this->assertNull($values['debt_to_equity_ratio']);
        $this->assertNull($values['equity_maneuverability_ratio']);
        $this->assertNull($values['asset_turnover']);
        $this->assertNull($values['current_asset_turnover']);
        $this->assertNull($values['working_capital_turnover_period']);
        $this->assertNull($values['short_term_liabilities_share']);
        $this->assertNull($values['long_term_liabilities_share']);
        $this->assertNull($values['bankruptcy_risk_score']);
        $this->assertNull($result['zone']);
    }

    public function test_missing_inputs_are_not_treated_as_zero(): void
    {
        $result = BalanceRatios::calculate([
            'current_assets' => 100,
        ]);

        $this->assertNull($result['values']['current_ratio']);
        $this->assertNull($result['values']['own_working_capital']);
        $this->assertNull($result['values']['bankruptcy_risk_score']);
        $this->assertNull($result['zone']);
    }

    public function test_bankruptcy_zone_thresholds(): void
    {
        $high = BalanceRatios::calculate($this->inputs([
            'working_capital' => 0,
            'retained_earnings' => 0,
            'profit_before_tax' => -500,
            'equity' => 50,
            'borrowed_capital' => 500,
            'revenue' => 100,
        ]));

        $low = BalanceRatios::calculate($this->inputs([
            'working_capital' => 500,
            'retained_earnings' => 300,
            'profit_before_tax' => 200,
            'equity' => 600,
            'borrowed_capital' => 200,
            'revenue' => 2000,
        ]));

        $this->assertSame('high', $high['zone']);
        $this->assertSame('low', $low['zone']);
    }

    public function test_turnover_period_handles_zero_turnover(): void
    {
        $result = BalanceRatios::calculate($this->inputs([
            'revenue' => 0,
            'average_current_assets' => 500,
        ]));

        $this->assertSame(0.0, $result['values']['current_asset_turnover']);
        $this->assertNull($result['values']['working_capital_turnover_period']);
    }
}

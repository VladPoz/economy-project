<?php

namespace Tests\Unit;

use App\Services\Formula\FormulaEngine;
use PHPUnit\Framework\TestCase;

class FormulaEngineTest extends TestCase
{
    private function evaluate(array $grid): array
    {
        return (new FormulaEngine())->evaluate($grid);
    }

    public function test_plain_numbers_and_arithmetic(): void
    {
        $result = $this->evaluate([
            [10, 20],
            ['=A1+B1', '=A1*1.5'],
            ['=(A1+B1)*2', '=10/4'],
        ]);

        $this->assertSame(30.0, $result['values']['A2']);
        $this->assertSame(15.0, $result['values']['B2']);
        $this->assertSame(60.0, $result['values']['A3']);
        $this->assertSame(2.5, $result['values']['B3']);
        $this->assertSame([], $result['errors']);
    }

    public function test_range_functions(): void
    {
        $result = $this->evaluate([
            [10],
            [20],
            [30],
            ['=SUM(A1:A3)', '=AVERAGE(A1:A3)', '=MIN(A1:A3)', '=MAX(A1:A3)', '=COUNT(A1:A3)'],
        ]);

        $this->assertSame(60.0, $result['values']['A4']);
        $this->assertSame(20.0, $result['values']['B4']);
        $this->assertSame(10.0, $result['values']['C4']);
        $this->assertSame(30.0, $result['values']['D4']);
        $this->assertSame(3.0, $result['values']['E4']);
    }

    public function test_scalar_functions_and_percent(): void
    {
        $result = $this->evaluate([
            [100],
            ['=A1*10%', '=ROUND(10/3, 2)', '=ABS(-7)', '=SQRT(81)', '=ROUND(2.345, 1)'],
        ]);

        $this->assertSame(10.0, $result['values']['A2']);
        $this->assertSame(3.33, $result['values']['B2']);
        $this->assertSame(7.0, $result['values']['C2']);
        $this->assertSame(9.0, $result['values']['D2']);
        $this->assertSame(2.3, $result['values']['E2']);
    }

    public function test_chained_references(): void
    {
        $result = $this->evaluate([
            [5],
            ['=A1*2'],
            ['=A2+1'],
        ]);

        $this->assertSame(11.0, $result['values']['A3']);
    }

    public function test_division_by_zero_is_reported(): void
    {
        $result = $this->evaluate([
            [10],
            ['=A1/0'],
        ]);

        $this->assertNull($result['values']['A2']);
        $this->assertSame('div0', $result['errors']['A2']);
    }

    public function test_circular_reference_is_reported(): void
    {
        $result = $this->evaluate([
            ['=B1', '=A1'],
        ]);

        $this->assertArrayHasKey('A1', $result['errors']);
        $this->assertArrayHasKey('B1', $result['errors']);
    }

    public function test_unknown_function_is_reported(): void
    {
        $result = $this->evaluate([
            ['=NOPE(1)'],
        ]);

        $this->assertSame('unknown_function', $result['errors']['A1']);
    }

    public function test_syntax_error_is_reported(): void
    {
        $result = $this->evaluate([
            ['=1+'],
        ]);

        $this->assertSame('syntax', $result['errors']['A1']);
    }

    public function test_empty_cells_are_zero(): void
    {
        $result = $this->evaluate([
            ['', null, '=SUM(A1:B1)'],
        ]);

        $this->assertSame(0.0, $result['values']['C1']);
    }
}

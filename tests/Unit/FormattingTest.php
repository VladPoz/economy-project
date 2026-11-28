<?php

namespace Tests\Unit;

use App\Support\CellReference;
use App\Support\NumberFormat;
use PHPUnit\Framework\TestCase;

class FormattingTest extends TestCase
{
    public function test_column_letters_round_trip(): void
    {
        $this->assertSame('A', CellReference::letter(0));
        $this->assertSame('Z', CellReference::letter(25));
        $this->assertSame('AA', CellReference::letter(26));
        $this->assertSame('AB', CellReference::letter(27));

        $this->assertSame(0, CellReference::index('A'));
        $this->assertSame(25, CellReference::index('Z'));
        $this->assertSame(26, CellReference::index('AA'));
    }

    public function test_reference_parsing(): void
    {
        $this->assertSame([0, 0], CellReference::parse('A1'));
        $this->assertSame([26, 9], CellReference::parse('AA10'));
        $this->assertNull(CellReference::parse('A0'));
        $this->assertNull(CellReference::parse('1A'));
    }

    public function test_number_formatting_per_locale(): void
    {
        $this->assertSame('1 234,5', NumberFormat::number(1234.5, 'kk'));
        $this->assertSame('1,234.5', NumberFormat::number(1234.5, 'en'));
        $this->assertSame('·', NumberFormat::number(null, 'kk'));
    }

    public function test_currency_and_percent(): void
    {
        $this->assertSame('1 000 ₸', NumberFormat::currency(1000, 'KZT', 'kk'));
        $this->assertSame('$1,000', NumberFormat::currency(1000, 'USD', 'en'));
        $this->assertSame('12,5%', NumberFormat::percent(12.5, 'kk'));
    }

    public function test_compact_numbers(): void
    {
        $this->assertSame('1,5M', NumberFormat::compact(1_500_000, 'kk'));
        $this->assertSame('2K', NumberFormat::compact(2000, 'kk'));
    }
}

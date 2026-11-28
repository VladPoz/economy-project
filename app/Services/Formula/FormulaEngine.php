<?php

namespace App\Services\Formula;

use App\Support\CellReference;

/**
 * Safe spreadsheet formula evaluator (no eval()).
 *
 * Supported: + - * / ^, parentheses, percentages, cell references (A1),
 * ranges (A1:B10) and SUM / AVERAGE / MIN / MAX / ROUND / ABS / SQRT / COUNT.
 */
class FormulaEngine
{
    private array $raw = [];

    private array $values = [];

    private array $errors = [];

    private array $visiting = [];

    /**
     * @param  array<int, array<int, string|int|float|null>>  $grid  [row => [column => raw value]]
     * @return array{values: array<string, float|null>, errors: array<string, string>}
     */
    public function evaluate(array $grid): array
    {
        $this->raw = [];
        $this->values = [];
        $this->errors = [];
        $this->visiting = [];

        foreach ($grid as $row => $cells) {
            foreach ($cells as $column => $raw) {
                $reference = CellReference::letter((int) $column).((int) $row + 1);
                $this->raw[$reference] = $raw;
            }
        }

        foreach (array_keys($this->raw) as $reference) {
            $this->resolve($reference);
        }

        ksort($this->values);

        return ['values' => $this->values, 'errors' => $this->errors];
    }

    private function resolve(string $reference): ?float
    {
        $reference = strtoupper($reference);

        if (array_key_exists($reference, $this->values)) {
            return $this->values[$reference];
        }

        if (isset($this->visiting[$reference])) {
            throw new FormulaException('circular');
        }

        $raw = $this->raw[$reference] ?? null;

        if ($raw === null || $raw === '') {
            return $this->values[$reference] = 0.0;
        }

        if (is_int($raw) || is_float($raw) || is_numeric(trim((string) $raw))) {
            return $this->values[$reference] = (float) $raw;
        }

        $raw = trim((string) $raw);

        if (! str_starts_with($raw, '=')) {
            return $this->values[$reference] = 0.0;
        }

        $this->visiting[$reference] = true;

        try {
            $tokens = $this->tokenize(substr($raw, 1));
            $parser = new FormulaParser($tokens, $this);
            $value = $parser->parse();

            if (! is_finite($value)) {
                throw new FormulaException('div0');
            }

            $this->values[$reference] = $value;
        } catch (FormulaException $exception) {
            $this->values[$reference] = null;
            $this->errors[$reference] = $exception->reason;
        } finally {
            unset($this->visiting[$reference]);
        }

        return $this->values[$reference];
    }

    /**
     * @return array<int, float>
     */
    public function rangeValues(string $from, string $to): array
    {
        $start = CellReference::parse($from);
        $end = CellReference::parse($to);

        if ($start === null || $end === null) {
            throw new FormulaException('syntax');
        }

        [$startColumn, $startRow] = $start;
        [$endColumn, $endRow] = $end;

        $values = [];

        for ($row = min($startRow, $endRow); $row <= max($startRow, $endRow); $row++) {
            for ($column = min($startColumn, $endColumn); $column <= max($startColumn, $endColumn); $column++) {
                $values[] = $this->valueOf(CellReference::letter($column).($row + 1));
            }
        }

        return $values;
    }

    public function valueOf(string $reference): float
    {
        $reference = strtoupper($reference);

        if (isset($this->errors[$reference])) {
            throw new FormulaException('ref');
        }

        $value = $this->resolve($reference);

        if ($value === null) {
            throw new FormulaException('ref');
        }

        return $value;
    }

    /**
     * @return array<int, array{0:string,1:string|float}>
     */
    private function tokenize(string $expression): array
    {
        $pattern = '/\s*([A-Za-z]{1,3}[1-9][0-9]*|[A-Za-z]+|[0-9]*\.?[0-9]+|\+|-|\*|\/|\^|%|\(|\)|,|;|:)/';

        preg_match_all($pattern, $expression, $matches, PREG_SET_ORDER);

        $tokens = [];

        foreach ($matches as $match) {
            $value = $match[1];

            if ($value === '') {
                continue;
            }

            if (is_numeric($value)) {
                $tokens[] = ['number', (float) $value];
            } elseif (preg_match('/^[A-Za-z]{1,3}[1-9][0-9]*$/', $value)) {
                $tokens[] = ['ref', strtoupper($value)];
            } elseif (preg_match('/^[A-Za-z]+$/', $value)) {
                $tokens[] = ['name', strtoupper($value)];
            } else {
                $tokens[] = ['symbol', $value];
            }
        }

        $tokens[] = ['eof', ''];

        return $tokens;
    }
}

<?php

namespace App\Services\Formula;

use App\Support\CellReference;

class FormulaParser
{
    private int $position = 0;

    /**
     * @param  array<int, array{0:string,1:string|float}>  $tokens
     */
    public function __construct(private readonly array $tokens, private readonly FormulaEngine $engine) {}

    public function parse(): float
    {
        $value = $this->expression();

        if ($this->peek()[0] !== 'eof') {
            throw new FormulaException('syntax');
        }

        return $value;
    }

    private function expression(): float
    {
        $value = $this->term();

        while (in_array($this->peek()[1], ['+', '-'], true) && $this->peek()[0] === 'symbol') {
            $operator = $this->next()[1];
            $right = $this->term();
            $value = $operator === '+' ? $value + $right : $value - $right;
        }

        return $value;
    }

    private function term(): float
    {
        $value = $this->factor();

        while (in_array($this->peek()[1], ['*', '/'], true) && $this->peek()[0] === 'symbol') {
            $operator = $this->next()[1];
            $right = $this->factor();

            if ($operator === '/' && $right == 0.0) {
                throw new FormulaException('div0');
            }

            $value = $operator === '*' ? $value * $right : $value / $right;
        }

        return $value;
    }

    private function factor(): float
    {
        $value = $this->unary();

        if ($this->peek()[0] === 'symbol' && $this->peek()[1] === '^') {
            $this->next();
            $value = $value ** $this->factor();
        }

        return $value;
    }

    private function unary(): float
    {
        $token = $this->peek();

        if ($token[0] === 'symbol' && in_array($token[1], ['+', '-'], true)) {
            $this->next();

            return $token[1] === '-' ? -$this->unary() : $this->unary();
        }

        return $this->postfix();
    }

    private function postfix(): float
    {
        $value = $this->primary();

        while ($this->peek()[0] === 'symbol' && $this->peek()[1] === '%') {
            $this->next();
            $value /= 100;
        }

        return $value;
    }

    private function primary(): float
    {
        $token = $this->next();

        if ($token[0] === 'number') {
            return (float) $token[1];
        }

        if ($token[0] === 'ref') {
            return $this->engine->valueOf($token[1]);
        }

        if ($token[0] === 'name') {
            return $this->functionCall($token[1]);
        }

        if ($token[0] === 'symbol' && $token[1] === '(') {
            $value = $this->expression();
            $this->expectSymbol(')');

            return $value;
        }

        throw new FormulaException('syntax');
    }

    private function functionCall(string $name): float
    {
        $this->expectSymbol('(');

        $arguments = [];

        if (! ($this->peek()[0] === 'symbol' && $this->peek()[1] === ')')) {
            do {
                $arguments[] = $this->argument();
            } while ($this->peek()[0] === 'symbol' && in_array($this->peek()[1], [',', ';'], true) && $this->next());
        }

        $this->expectSymbol(')');

        return $this->applyFunction($name, $arguments);
    }

    /**
     * @return float|array<int, float>
     */
    private function argument(): float|array
    {
        $token = $this->peek();

        if ($token[0] === 'ref' && ($this->tokens[$this->position + 1][0] ?? null) === 'symbol' && ($this->tokens[$this->position + 1][1] ?? null) === ':') {
            $from = $this->next()[1];
            $this->next();
            $to = $this->next();

            if ($to[0] !== 'ref') {
                throw new FormulaException('syntax');
            }

            return $this->engine->rangeValues($from, $to[1]);
        }

        return $this->expression();
    }

    /**
     * @param  array<int, float|array<int, float>>  $arguments
     */
    private function applyFunction(string $name, array $arguments): float
    {
        $flatten = function (array $values): array {
            $result = [];

            foreach ($values as $value) {
                if (is_array($value)) {
                    foreach ($value as $item) {
                        $result[] = $item;
                    }
                } else {
                    $result[] = $value;
                }
            }

            return $result;
        };

        $numbers = $flatten($arguments);

        return match ($name) {
            'SUM' => array_sum($numbers),
            'AVERAGE', 'AVG' => $this->average($numbers),
            'MIN' => $numbers === [] ? 0.0 : min($numbers),
            'MAX' => $numbers === [] ? 0.0 : max($numbers),
            'COUNT' => (float) count($numbers),
            'ABS' => abs($this->single($numbers)),
            'SQRT' => sqrt(max(0, $this->single($numbers))),
            'ROUND' => round($this->single($numbers), (int) ($numbers[1] ?? 0)),
            default => throw new FormulaException('unknown_function'),
        };
    }

    /**
     * @param  array<int, float>  $numbers
     */
    private function average(array $numbers): float
    {
        if ($numbers === []) {
            throw new FormulaException('div0');
        }

        return array_sum($numbers) / count($numbers);
    }

    /**
     * @param  array<int, float>  $numbers
     */
    private function single(array $numbers): float
    {
        if ($numbers === []) {
            throw new FormulaException('syntax');
        }

        return (float) $numbers[0];
    }

    private function expectSymbol(string $symbol): void
    {
        $token = $this->next();

        if ($token[0] !== 'symbol' || $token[1] !== $symbol) {
            throw new FormulaException('syntax');
        }
    }

    /**
     * @return array{0:string,1:string|float}
     */
    private function peek(): array
    {
        return $this->tokens[$this->position] ?? ['eof', ''];
    }

    /**
     * @return array{0:string,1:string|float}
     */
    private function next(): array
    {
        $token = $this->tokens[$this->position] ?? ['eof', ''];
        $this->position++;

        return $token;
    }
}

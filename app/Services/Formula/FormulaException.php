<?php

namespace App\Services\Formula;

use RuntimeException;

class FormulaException extends RuntimeException
{
    public function __construct(public readonly string $reason)
    {
        parent::__construct($reason);
    }
}

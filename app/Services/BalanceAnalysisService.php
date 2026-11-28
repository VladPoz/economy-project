<?php

namespace App\Services;

use App\Models\Report;
use App\Support\BalanceRatios;

class BalanceAnalysisService
{
    /**
     * @return array<string, float|null>
     */
    public function inputs(Report $report): array
    {
        $stored = $report->settingsValue('balance_inputs', []);
        $stored = is_array($stored) ? $stored : [];

        $inputs = [];

        foreach (BalanceRatios::inputKeys() as $key) {
            $value = $stored[$key] ?? null;
            $inputs[$key] = ($value === null || $value === '' || ! is_numeric($value))
                ? null
                : (float) $value;
        }

        return $inputs;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function save(Report $report, array $data): void
    {
        $settings = $report->settings ?? [];
        $inputs = [];

        foreach (BalanceRatios::inputKeys() as $key) {
            $value = $data[$key] ?? null;
            $inputs[$key] = ($value === null || $value === '')
                ? null
                : round((float) $value, 2);
        }

        $settings['balance_inputs'] = $inputs;

        $report->update(['settings' => $settings]);
    }

    public function hasInputs(Report $report): bool
    {
        foreach ($this->inputs($report) as $value) {
            if ($value !== null) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{values: array<string, float|null>, zone: string|null}
     */
    public function results(Report $report): array
    {
        return BalanceRatios::calculate($this->inputs($report));
    }
}

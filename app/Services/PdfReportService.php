<?php

namespace App\Services;

use App\Models\Report;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class PdfReportService
{
    public function __construct(private readonly BalanceAnalysisService $balance) {}

    public function download(Report $report): Response
    {
        $report->load(['user', 'columns', 'rows.cells']);

        $columns = $report->columns->values();
        $rows = $report->rows->values();

        $chart = $this->chartData($report);

        $orientation = $columns->count() > 6 ? 'landscape' : 'portrait';

        $pdf = Pdf::loadView('reports.pdf', [
            'report' => $report,
            'columns' => $columns,
            'rows' => $rows,
            'chart' => $chart,
            'locale' => app()->getLocale(),
            'balanceEnabled' => $report->category === 'balance'
                || (bool) $report->settingsValue('balance_analysis', false),
            'balanceHasInputs' => $this->balance->hasInputs($report),
            'balanceResults' => $this->balance->results($report),
        ])->setPaper('a4', $orientation);

        $pdf->setOption('isRemoteEnabled', false);
        $pdf->setOption('defaultFont', 'DejaVu Sans');

        $name = Str::slug($report->title);

        return $pdf->download(($name !== '' ? $name : 'report-'.$report->id).'.pdf');
    }

    /**
     * @return array{labels: array<int, string>, data: array<int, float>, max: float}
     */
    private function chartData(Report $report): array
    {
        $columns = $report->columns->values();
        $totalRows = $report->rows->where('row_type', 'total');

        if ($totalRows->isEmpty()) {
            $totalRows = $report->rows->whereIn('row_type', ['data', 'total']);
        }

        $data = [];

        foreach ($columns as $index => $column) {
            $sum = 0.0;

            foreach ($totalRows as $row) {
                $cell = $row->cells->firstWhere('report_column_id', $column->id);
                $sum += (float) ($cell?->calculated_value ?? 0);
            }

            $data[] = round($sum, 2);
        }

        return [
            'labels' => $columns->pluck('label')->all(),
            'data' => $data,
            'max' => max(1, ...array_map(fn ($value) => abs($value), $data)),
        ];
    }
}

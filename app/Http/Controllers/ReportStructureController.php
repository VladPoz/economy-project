<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveReportRequest;
use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ReportStructureController extends Controller
{
    public function __construct(private readonly ReportService $reports) {}

    public function update(SaveReportRequest $request, Report $report): JsonResponse|RedirectResponse
    {
        $data = $request->validated();

        $report = $this->reports->saveStructure(
            $report,
            $data['columns'],
            $data['rows'],
            $data['settings'] ?? null,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'saved_at' => now()->toIso8601String(),
                'structure' => $this->reports->structurePayload($report),
            ]);
        }

        return redirect()->route('reports.edit', $report)->with('success', __('reports.updated'));
    }
}

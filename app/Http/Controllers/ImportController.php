<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    public function __construct(private readonly ReportService $reports) {}

    public function store(Request $request, Report $report): RedirectResponse
    {
        abort_unless($report->isPublished(), 404);

        if ($report->isOwnedBy($request->user())) {
            return back()->with('error', __('workshop.own_report'));
        }

        $copy = $this->reports->duplicate($report, $request->user(), true);

        return redirect()->route('reports.edit', $copy)->with('success', __('workshop.import_success'));
    }
}

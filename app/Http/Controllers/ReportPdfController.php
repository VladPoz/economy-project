<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\PdfReportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReportPdfController extends Controller
{
    public function __invoke(Request $request, Report $report, PdfReportService $pdf): Response
    {
        $this->authorize('download', $report);

        return $pdf->download($report);
    }
}

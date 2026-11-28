<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function __construct(private readonly ReportService $reports) {}

    public function index(): View
    {
        return view('templates.index', ['templates' => config('templates')]);
    }

    public function create(Request $request, string $key): RedirectResponse
    {
        $report = $this->reports->createFromTemplate($request->user(), $key);

        abort_if($report === null, 404);

        return redirect()->route('reports.edit', $report)->with('success', __('templates.created'));
    }
}

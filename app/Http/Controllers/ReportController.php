<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Models\Report;
use App\Services\BalanceAnalysisService;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reports,
        private readonly BalanceAnalysisService $balance,
    ) {}

    public function index(Request $request): View
    {
        $query = $request->user()->reports()->withCount('rows');

        if ($term = $request->string('q')->toString()) {
            $query->search($term);
        }

        if ($status = $request->string('status')->toString()) {
            if (in_array($status, Report::STATUSES, true)) {
                $query->where('status', $status);
            }
        }

        match ($request->string('sort')->toString()) {
            'newest' => $query->latest(),
            'likes' => $query->orderByDesc('likes_count'),
            'popularity' => $query->orderByDesc('popularity_score'),
            default => $query->latest('updated_at'),
        };

        return view('reports.index', [
            'reports' => $query->paginate(9)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('reports.create');
    }

    public function store(StoreReportRequest $request): RedirectResponse
    {
        $report = $this->reports->create($request->user(), $request->validated());

        return redirect()->route('reports.edit', $report)->with('success', __('reports.created'));
    }

    public function show(Request $request, Report $report): View
    {
        $this->authorize('view', $report);

        $this->registerView($request, $report);

        return view('reports.show', $this->showData($report, $request));
    }

    public function shared(Request $request, string $token): View
    {
        $report = Report::where('share_token', $token)->firstOrFail();

        $this->registerView($request, $report);

        return view('reports.show', $this->showData($report, $request, true));
    }

    public function edit(Report $report): View
    {
        $this->authorize('update', $report);

        $report->load(['columns', 'rows.cells']);

        return view('reports.builder', [
            'report' => $report,
            'structure' => $this->reports->structurePayload($report),
            'balanceEnabled' => $this->balanceEnabled($report),
            'balanceHasInputs' => $this->balance->hasInputs($report),
            'balanceInputs' => $this->balance->inputs($report),
        ]);
    }

    public function update(UpdateReportRequest $request, Report $report): RedirectResponse
    {
        $report->update($request->validated());

        return redirect()->route('reports.edit', $report)->with('success', __('reports.updated'));
    }

    public function destroy(Report $report): RedirectResponse
    {
        $this->authorize('delete', $report);

        $this->reports->delete($report);

        return redirect()->route('reports.index')->with('success', __('reports.deleted'));
    }

    public function publish(Report $report): RedirectResponse
    {
        $this->authorize('publish', $report);

        $this->reports->publish($report);

        return back()->with('success', __('reports.published'));
    }

    public function unpublish(Report $report): RedirectResponse
    {
        $this->authorize('publish', $report);

        $this->reports->unpublish($report);

        return back()->with('success', __('reports.unpublished'));
    }

    public function duplicate(Request $request, Report $report): RedirectResponse
    {
        $this->authorize('view', $report);

        $copy = $this->reports->duplicate($report, $request->user());

        return redirect()->route('reports.edit', $copy)->with('success', __('reports.duplicated'));
    }

    private function showData(Report $report, Request $request, bool $shared = false): array
    {
        $report->load(['user', 'columns', 'rows.cells']);

        $liked = $request->user()
            ? $report->likes()->where('user_id', $request->user()->id)->exists()
            : false;

        $complained = $request->user()
            ? $report->complaints()->where('user_id', $request->user()->id)->exists()
            : false;

        return [
            'report' => $report,
            'liked' => $liked,
            'complained' => $complained,
            'shared' => $shared,
            'canManage' => ! $shared && $request->user()?->can('update', $report),
            'balanceEnabled' => $this->balanceEnabled($report),
            'balanceHasInputs' => $this->balance->hasInputs($report),
            'balanceResults' => $this->balance->results($report),
        ];
    }

    private function balanceEnabled(Report $report): bool
    {
        return $report->category === 'balance'
            || (bool) $report->settingsValue('balance_analysis', false);
    }

    private function registerView(Request $request, Report $report): void
    {
        $key = 'report_viewed_'.$report->id;

        if (! $request->session()->has($key)) {
            $request->session()->put($key, true);
            $report->increment('views_count');
        }
    }
}

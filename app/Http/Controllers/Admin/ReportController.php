<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = Report::withTrashed()->with('user')->withCount('complaints');

        if ($term = $request->string('q')->toString()) {
            $query->where(function ($query) use ($term) {
                $query->where('title', 'like', "%{$term}%")
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$term}%"));
            });
        }

        match ($request->string('filter')->toString()) {
            'trashed' => $query->onlyTrashed(),
            'hidden' => $query->where('status', 'hidden'),
            'published' => $query->where('is_public', true)->where('status', 'published'),
            default => null,
        };

        return view('admin.reports', [
            'reports' => $query->latest('updated_at')->paginate(15)->withQueryString(),
        ]);
    }

    public function hide(Report $report): RedirectResponse
    {
        $report->update(['status' => 'hidden', 'is_public' => false]);

        return back()->with('success', __('admin.report_hidden'));
    }

    public function unhide(Report $report): RedirectResponse
    {
        $report->update([
            'status' => $report->published_at ? 'published' : 'draft',
            'is_public' => (bool) $report->published_at,
        ]);

        return back()->with('success', __('admin.report_unhidden'));
    }

    public function destroy(Report $report): RedirectResponse
    {
        $report->delete();

        return back()->with('success', __('admin.report_deleted'));
    }

    public function restore(string $report): RedirectResponse
    {
        $model = Report::withTrashed()->findOrFail($report);
        $model->restore();
        $model->update(['status' => 'draft', 'is_public' => false]);

        return back()->with('success', __('admin.report_restored'));
    }
}

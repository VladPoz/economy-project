<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $query = Complaint::with(['report.user', 'user']);

        if ($status = $request->string('status')->toString()) {
            if (in_array($status, Complaint::STATUSES, true)) {
                $query->where('status', $status);
            }
        }

        return view('admin.complaints', [
            'complaints' => $query->latest()->paginate(15)->withQueryString(),
        ]);
    }

    public function resolve(Request $request, Complaint $complaint): RedirectResponse
    {
        $complaint->update([
            'status' => 'resolved',
            'resolved_by' => $request->user()->id,
            'resolved_at' => now(),
        ]);

        return back()->with('success', __('admin.complaint_resolved'));
    }

    public function dismiss(Request $request, Complaint $complaint): RedirectResponse
    {
        $complaint->update([
            'status' => 'dismissed',
            'resolved_by' => $request->user()->id,
            'resolved_at' => now(),
        ]);

        return back()->with('success', __('admin.complaint_dismissed'));
    }

    public function deleteReport(Request $request, Complaint $complaint): RedirectResponse
    {
        $report = $complaint->report;

        if ($report) {
            $report->delete();

            Complaint::where('report_id', $report->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'resolved',
                    'resolved_by' => $request->user()->id,
                    'resolved_at' => now(),
                ]);
        }

        return back()->with('success', __('admin.report_deleted'));
    }
}

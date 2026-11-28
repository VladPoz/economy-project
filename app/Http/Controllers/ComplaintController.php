<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComplaintRequest;
use App\Models\Complaint;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function store(StoreComplaintRequest $request, Report $report): RedirectResponse
    {
        Complaint::create([
            'report_id' => $report->id,
            'user_id' => $request->user()->id,
            'reason' => $request->validated('reason'),
            'comment' => $request->validated('comment'),
            'status' => 'pending',
        ]);

        return back()->with('success', __('workshop.complaint_sent'));
    }
}

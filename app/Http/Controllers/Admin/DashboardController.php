<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Report;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'pending' => Complaint::pending()->count(),
            'reports' => Report::count(),
            'published' => Report::published()->count(),
            'users' => User::count(),
        ];

        $recent = Complaint::with(['report', 'user'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}

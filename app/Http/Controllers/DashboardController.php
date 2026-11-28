<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $reports = $user->reports()->withCount('rows')->latest()->get();

        $stats = [
            'reports' => $reports->count(),
            'likes' => $reports->sum('likes_count'),
            'imports' => $reports->sum('imports_count'),
            'views' => $reports->sum('views_count'),
        ];

        $recent = $reports->take(5);

        $months = collect(range(5, 0))->map(fn (int $offset) => now()->subMonths($offset)->startOfMonth());

        $chart = [
            'labels' => $months->map(fn ($month) => $month->format('m.Y'))->all(),
            'data' => $months->map(function ($month) use ($reports) {
                return $reports->filter(fn ($report) => $report->created_at->format('Y-m') === $month->format('Y-m'))->count();
            })->all(),
        ];

        return view('dashboard', compact('stats', 'recent', 'chart'));
    }
}

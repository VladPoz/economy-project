<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\User;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(): View
    {
        $featured = Report::published()
            ->with(['user', 'columns', 'rows.cells'])
            ->latest('published_at')
            ->first();

        $published = Report::published()
            ->with(['user', 'columns', 'rows.cells'])
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('landing', [
            'featured' => $featured,
            'published' => $published,
            'reportsCount' => Report::published()->count(),
            'usersCount' => User::count(),
            'templatesCount' => count(config('templates')),
        ]);
    }
}

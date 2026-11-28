<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkshopController extends Controller
{
    public function index(Request $request): View
    {
        $query = Report::published()->with('user');

        if ($term = $request->string('q')->toString()) {
            $query->search($term);
        }

        if ($category = $request->string('category')->toString()) {
            if (in_array($category, Report::CATEGORIES, true)) {
                $query->where('category', $category);
            }
        }

        if ($currency = $request->string('currency')->toString()) {
            if (in_array($currency, Report::CURRENCIES, true)) {
                $query->where('currency', $currency);
            }
        }

        match ($request->string('sort')->toString()) {
            'likes' => $query->orderByDesc('likes_count'),
            'newest' => $query->latest('published_at'),
            'imports' => $query->orderByDesc('imports_count'),
            default => $query->orderByDesc('popularity_score'),
        };

        $reports = $query->paginate(12)->withQueryString();

        $likedIds = $request->user()
            ? Like::where('user_id', $request->user()->id)
                ->whereIn('report_id', $reports->pluck('id'))
                ->pluck('report_id')
                ->all()
            : [];

        return view('workshop.index', compact('reports', 'likedIds'));
    }

    public function show(Request $request, Report $report): View
    {
        $report = Report::published()
            ->with(['user', 'columns', 'rows.cells'])
            ->findOrFail($report->id);

        $key = 'report_viewed_'.$report->id;

        if (! $request->session()->has($key)) {
            $request->session()->put($key, true);
            $report->increment('views_count');
        }

        $liked = $request->user()
            ? $report->likes()->where('user_id', $request->user()->id)->exists()
            : false;

        $complained = $request->user()
            ? $report->complaints()->where('user_id', $request->user()->id)->exists()
            : false;

        return view('workshop.show', [
            'report' => $report,
            'liked' => $liked,
            'complained' => $complained,
            'isOwner' => $report->isOwnedBy($request->user()),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function __construct(private readonly ReportService $reports) {}

    public function toggle(Request $request, Report $report): JsonResponse|RedirectResponse
    {
        abort_unless($report->isPublished(), 404);

        $like = Like::where('user_id', $request->user()->id)
            ->where('report_id', $report->id)
            ->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            Like::create([
                'user_id' => $request->user()->id,
                'report_id' => $report->id,
            ]);
            $liked = true;
        }

        $report->likes_count = $report->likes()->count();
        $report->recalculatePopularity();
        $report->saveQuietly();

        if ($request->expectsJson()) {
            return response()->json([
                'liked' => $liked,
                'likes_count' => $report->likes_count,
            ]);
        }

        return back();
    }
}

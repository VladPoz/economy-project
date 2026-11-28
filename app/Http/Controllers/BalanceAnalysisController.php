<?php

namespace App\Http\Controllers;

use App\Http\Requests\BalanceInputRequest;
use App\Models\Report;
use App\Services\BalanceAnalysisService;
use Illuminate\Http\RedirectResponse;

class BalanceAnalysisController extends Controller
{
    public function __construct(private readonly BalanceAnalysisService $balance) {}

    public function update(BalanceInputRequest $request, Report $report): RedirectResponse
    {
        $this->balance->save($report, $request->validated());

        return back()->with('success', __('balance.saved'));
    }
}

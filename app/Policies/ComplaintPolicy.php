<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\Report;
use App\Models\User;

class ComplaintPolicy
{
    public function create(User $user, Report $report): bool
    {
        if ($report->isOwnedBy($user) || ! $report->isPublished()) {
            return false;
        }

        return ! Complaint::where('user_id', $user->id)
            ->where('report_id', $report->id)
            ->exists();
    }
}

<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    public function view(?User $user, Report $report): bool
    {
        return $report->canBeViewedBy($user);
    }

    public function update(User $user, Report $report): bool
    {
        return $report->isOwnedBy($user) || $user->isAdmin();
    }

    public function delete(User $user, Report $report): bool
    {
        return $report->isOwnedBy($user) || $user->isAdmin();
    }

    public function publish(User $user, Report $report): bool
    {
        return $report->isOwnedBy($user);
    }

    public function download(?User $user, Report $report): bool
    {
        return $report->canBeViewedBy($user);
    }
}

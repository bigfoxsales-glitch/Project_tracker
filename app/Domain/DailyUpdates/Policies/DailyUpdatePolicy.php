<?php

namespace App\Domain\DailyUpdates\Policies;

use App\Domain\DailyUpdates\Models\DailyUpdate;
use App\Models\User;

class DailyUpdatePolicy
{
    public function viewAny(User $user): bool { return $user->hasPermission('daily_updates.view'); }
    public function view(User $user, DailyUpdate $update): bool { return $user->hasRole('admin') || $user->id === $update->submitted_by; }
    public function create(User $user): bool { return $user->hasPermission('daily_updates.create'); }
}

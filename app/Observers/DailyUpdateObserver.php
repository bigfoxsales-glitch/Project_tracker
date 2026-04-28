<?php

namespace App\Observers;

use App\Domain\DailyUpdates\Models\DailyUpdate;
use App\Domain\Dashboard\Services\DashboardService;

class DailyUpdateObserver
{
    public function created(DailyUpdate $dailyUpdate): void { app(DashboardService::class)->clearCache($dailyUpdate->project?->branch_id); }
    public function updated(DailyUpdate $dailyUpdate): void { app(DashboardService::class)->clearCache($dailyUpdate->project?->branch_id); }
}

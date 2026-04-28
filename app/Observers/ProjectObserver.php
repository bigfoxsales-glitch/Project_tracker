<?php

namespace App\Observers;

use App\Domain\Dashboard\Services\DashboardService;
use App\Domain\Projects\Models\Project;

class ProjectObserver
{
    public function updated(Project $project): void { app(DashboardService::class)->clearCache($project->branch_id); }
    public function created(Project $project): void { app(DashboardService::class)->clearCache($project->branch_id); }
    public function deleted(Project $project): void { app(DashboardService::class)->clearCache($project->branch_id); }
}

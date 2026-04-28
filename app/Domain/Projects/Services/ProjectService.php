<?php

namespace App\Domain\Projects\Services;

use App\Domain\AuditLogs\Services\ActivityFeedService;
use App\Domain\Projects\Models\Project;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProjectService
{
    public function __construct(private readonly ActivityFeedService $activityFeed) {}

    public function create(array $data, User $actor): Project
    {
        return DB::transaction(function () use ($data, $actor) {
            $project = Project::create($data + [
                'branch_id' => $actor->branch_id,
                'status' => 'active',
                'health_status' => 'green',
                'created_by' => $actor->id,
                'updated_by' => $actor->id,
            ]);
            $this->recalculateHealthAndDelay($project);
            $this->activityFeed->record('project.created', 'Project created', $project, $actor, $project);
            return $project->refresh();
        });
    }

    public function update(Project $project, array $data, User $actor): Project
    {
        return DB::transaction(function () use ($project, $data, $actor) {
            $project->update($data + ['updated_by' => $actor->id]);
            $this->recalculateHealthAndDelay($project);
            $this->activityFeed->record('project.updated', 'Project updated', $project, $actor, $project);
            return $project->refresh();
        });
    }

    public function calculateDelay(Project $project): int
    {
        if ($project->completed_at || !$project->target_date) return 0;
        $target = Carbon::parse($project->target_date)->startOfDay();
        return $target->isPast() ? $target->diffInDays(now()->startOfDay()) : 0;
    }

    public function calculateHealth(Project $project): string
    {
        $budget = (float) $project->budget_limit;
        $usage = $budget > 0 ? ((float) $project->approved_expense_total / $budget) * 100 : 0;
        $missing = !$project->last_updated_at || !Carbon::parse($project->last_updated_at)->isToday();
        if ($this->calculateDelay($project) >= 3 || $usage >= 100) return 'red';
        if ($this->calculateDelay($project) >= 1 || $usage >= 90 || $missing) return 'yellow';
        return 'green';
    }

    public function recalculateHealthAndDelay(Project $project): Project
    {
        $project->forceFill(['delay_days' => $this->calculateDelay($project), 'health_status' => $this->calculateHealth($project)])->save();
        return $project;
    }
}

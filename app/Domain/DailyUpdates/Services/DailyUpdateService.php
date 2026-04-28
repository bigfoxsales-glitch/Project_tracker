<?php

namespace App\Domain\DailyUpdates\Services;

use App\Domain\AuditLogs\Services\ActivityFeedService;
use App\Domain\DailyUpdates\Models\DailyUpdate;
use App\Domain\Planner\Models\ProjectDay;
use App\Domain\Projects\Models\Project;
use App\Domain\Projects\Services\ProjectService;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DailyUpdateService
{
    public function __construct(private readonly ProjectService $projects, private readonly ActivityFeedService $activityFeed) {}

    public function submit(Project $project, array $data, User $actor): DailyUpdate
    {
        return DB::transaction(function () use ($project, $data, $actor) {
            $date = $data['update_date'];
            if (DailyUpdate::where('project_id', $project->id)->whereDate('update_date', $date)->exists()) {
                throw new RuntimeException('Daily update already exists for this project/date.');
            }
            $day = ProjectDay::firstOrCreate(['project_id' => $project->id, 'plan_date' => $date], ['day_number' => (int) date('j', strtotime($date)), 'planned_work' => 'Auto-created from daily update', 'created_by' => $actor->id]);
            $total = round((float)($data['fuel_amount'] ?? 0) + (float)($data['food_amount'] ?? 0) + (float)($data['travel_amount'] ?? 0) + (float)($data['misc_amount'] ?? 0), 2);
            $update = DailyUpdate::create($data + ['project_id' => $project->id, 'project_day_id' => $day->id, 'submitted_by' => $actor->id, 'total_expense_amount' => $total, 'created_by' => $actor->id, 'updated_by' => $actor->id]);
            $day->update(['actual_work' => $update->work_completed, 'daily_expense_total' => $total, 'status' => 'in_progress', 'updated_by' => $actor->id]);
            $project->forceFill(['last_updated_at' => now(), 'updated_by' => $actor->id])->save();
            $this->projects->recalculateHealthAndDelay($project);
            $this->activityFeed->record('daily_update.submitted', 'Daily update submitted', $update, $actor, $project);
            return $update;
        });
    }
}

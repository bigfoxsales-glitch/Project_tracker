<?php

namespace App\Domain\DailyUpdates\Jobs;

use App\Domain\Notifications\Notifications\MissingDailyUpdateNotification;
use App\Domain\Projects\Models\Project;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CheckMissingDailyUpdatesJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        Project::with('manager')->active()->whereDoesntHave('dailyUpdates', fn ($q) => $q->whereDate('update_date', today()))->chunkById(100, function ($projects) {
            foreach ($projects as $project) {
                $project->manager?->notify(new MissingDailyUpdateNotification($project));
                $project->update(['health_status' => $project->delay_days > 0 ? 'red' : 'yellow']);
            }
        });
    }
}

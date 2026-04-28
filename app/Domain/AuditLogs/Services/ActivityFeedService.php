<?php

namespace App\Domain\AuditLogs\Services;

use App\Domain\AuditLogs\Models\ActivityFeedItem;
use App\Domain\Projects\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityFeedService
{
    public function record(string $event, string $title, ?Model $subject = null, ?User $actor = null, ?Project $project = null, ?string $description = null, array $metadata = []): ActivityFeedItem
    {
        return ActivityFeedItem::create([
            'branch_id' => $project?->branch_id ?? $actor?->branch_id,
            'project_id' => $project?->id,
            'user_id' => $actor?->id,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'event' => $event,
            'title' => $title,
            'description' => $description,
            'metadata' => $metadata ?: null,
            'occurred_at' => now(),
        ]);
    }
}

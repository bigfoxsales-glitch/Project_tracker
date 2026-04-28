<?php

namespace App\Domain\AuditLogs\Services;

use App\Domain\AuditLogs\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditLogService
{
    public function record(string $action, ?Model $model = null, ?User $actor = null, ?array $oldValues = null, ?array $newValues = null): AuditLog
    {
        return AuditLog::create([
            'branch_id' => $model->branch_id ?? $actor?->branch_id,
            'user_id' => $actor?->id,
            'auditable_type' => $model?->getMorphClass(),
            'auditable_id' => $model?->getKey(),
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
        ]);
    }
}

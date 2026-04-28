<?php

namespace App\Domain\Approvals\Services;

use App\Domain\Approvals\Models\ApprovalRequest;
use App\Domain\Projects\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ApprovalWorkflowService
{
    public function createRequest(Model $approvable, string $type, User $requestedBy, ?string $note = null): ApprovalRequest
    {
        return DB::transaction(fn () => ApprovalRequest::create([
            'approvable_type' => $approvable->getMorphClass(),
            'approvable_id' => $approvable->getKey(),
            'type' => $type,
            'status' => 'pending',
            'requested_by' => $requestedBy->id,
            'requested_at' => now(),
            'request_note' => $note,
        ]));
    }

    public function approve(ApprovalRequest $request, User $actor, ?string $note = null): ApprovalRequest
    {
        if ($request->status !== 'pending') throw new RuntimeException('Only pending approval requests can be approved.');
        $request->update(['status' => 'approved', 'approved_by' => $actor->id, 'decided_at' => now(), 'decision_note' => $note]);
        if ($request->type === 'project_closure' && $request->approvable instanceof Project) {
            $request->approvable->update(['status' => 'completed', 'completed_at' => now(), 'closed_at' => now(), 'updated_by' => $actor->id]);
        }
        return $request->refresh();
    }

    public function reject(ApprovalRequest $request, User $actor, string $reason): ApprovalRequest
    {
        if ($request->status !== 'pending') throw new RuntimeException('Only pending approval requests can be rejected.');
        $request->update(['status' => 'rejected', 'approved_by' => $actor->id, 'decided_at' => now(), 'decision_note' => $reason]);
        return $request->refresh();
    }
}

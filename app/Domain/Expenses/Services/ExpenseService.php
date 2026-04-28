<?php

namespace App\Domain\Expenses\Services;

use App\Domain\AuditLogs\Services\ActivityFeedService;
use App\Domain\Expenses\Models\Expense;
use App\Domain\Projects\Models\Project;
use App\Domain\Projects\Services\ProjectService;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ExpenseService
{
    public function __construct(private readonly ProjectService $projects, private readonly ActivityFeedService $activityFeed) {}

    public function create(Project $project, array $data, User $actor): Expense
    {
        return DB::transaction(function () use ($project, $data, $actor) {
            $amount = round((float) $data['amount'], 2);
            $tax = round((float) ($data['tax_amount'] ?? 0), 2);
            $expense = Expense::create($data + ['branch_id' => $project->branch_id, 'project_id' => $project->id, 'amount' => $amount, 'tax_amount' => $tax, 'total_amount' => $amount + $tax, 'approval_status' => 'pending', 'submitted_by' => $actor->id, 'created_by' => $actor->id, 'updated_by' => $actor->id]);
            $this->recalculateProjectTotals($project);
            $this->activityFeed->record('expense.created', 'Expense submitted', $expense, $actor, $project);
            return $expense;
        });
    }

    public function approve(Expense $expense, User $actor): Expense
    {
        if ($expense->approval_status !== 'pending') throw new RuntimeException('Only pending expenses can be approved.');
        $expense->update(['approval_status' => 'approved', 'approved_by' => $actor->id, 'approved_at' => now(), 'updated_by' => $actor->id]);
        $this->recalculateProjectTotals($expense->project);
        $this->activityFeed->record('expense.approved', 'Expense approved', $expense, $actor, $expense->project);
        return $expense->refresh();
    }

    public function reject(Expense $expense, User $actor, string $reason): Expense
    {
        if ($expense->approval_status !== 'pending') throw new RuntimeException('Only pending expenses can be rejected.');
        $expense->update(['approval_status' => 'rejected', 'approved_by' => $actor->id, 'approved_at' => now(), 'rejection_reason' => $reason, 'updated_by' => $actor->id]);
        $this->recalculateProjectTotals($expense->project);
        return $expense->refresh();
    }

    public function recalculateProjectTotals(Project $project): Project
    {
        $project->forceFill([
            'approved_expense_total' => Expense::where('project_id', $project->id)->where('approval_status', 'approved')->sum('total_amount'),
            'pending_expense_total' => Expense::where('project_id', $project->id)->where('approval_status', 'pending')->sum('total_amount'),
        ])->save();
        $this->projects->recalculateHealthAndDelay($project);
        return $project->refresh();
    }
}

<?php

namespace App\Domain\Dashboard\Services;

use App\Domain\Expenses\Models\Expense;
use App\Domain\Projects\Models\Project;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    public function kpis(?int $branchId = null): array
    {
        return Cache::remember('dashboard:kpis:'.($branchId ?: 'all'), 60, fn () => [
            'active_projects' => Project::when($branchId, fn ($q) => $q->where('branch_id', $branchId))->where('status', 'active')->count(),
            'delayed_projects' => Project::when($branchId, fn ($q) => $q->where('branch_id', $branchId))->where('delay_days', '>', 0)->count(),
            'missing_updates' => Project::when($branchId, fn ($q) => $q->where('branch_id', $branchId))->where('status', 'active')->whereDoesntHave('dailyUpdates', fn ($q) => $q->whereDate('update_date', today()))->count(),
            'pending_expenses' => Expense::when($branchId, fn ($q) => $q->where('branch_id', $branchId))->where('approval_status', 'pending')->count(),
            'approved_expense_total' => (float) Expense::when($branchId, fn ($q) => $q->where('branch_id', $branchId))->approved()->sum('total_amount'),
        ]);
    }

    public function tvProjects(?int $branchId = null)
    {
        return Project::with(['customer', 'manager'])->when($branchId, fn ($q) => $q->where('branch_id', $branchId))->active()->priorityOrder()->limit(50)->get();
    }

    public function clearCache(?int $branchId = null): void
    {
        Cache::forget('dashboard:kpis:'.($branchId ?: 'all'));
    }
}

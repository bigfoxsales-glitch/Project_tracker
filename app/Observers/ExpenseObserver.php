<?php

namespace App\Observers;

use App\Domain\Dashboard\Services\DashboardService;
use App\Domain\Expenses\Models\Expense;

class ExpenseObserver
{
    public function created(Expense $expense): void { app(DashboardService::class)->clearCache($expense->branch_id); }
    public function updated(Expense $expense): void { app(DashboardService::class)->clearCache($expense->branch_id); }
}

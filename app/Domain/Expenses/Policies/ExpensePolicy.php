<?php

namespace App\Domain\Expenses\Policies;

use App\Domain\Expenses\Models\Expense;
use App\Models\User;

class ExpensePolicy
{
    public function viewAny(User $user): bool { return $user->hasPermission('expenses.view'); }
    public function view(User $user, Expense $expense): bool { return $user->hasRole('admin') || $user->branch_id === $expense->branch_id; }
    public function create(User $user): bool { return $user->hasPermission('expenses.create'); }
    public function approve(User $user, Expense $expense): bool { return $user->hasPermission('expenses.approve') && $expense->approval_status === 'pending'; }
}

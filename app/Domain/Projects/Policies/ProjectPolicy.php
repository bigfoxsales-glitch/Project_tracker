<?php

namespace App\Domain\Projects\Policies;

use App\Domain\Projects\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user): bool { return $user->hasPermission('projects.view'); }
    public function view(User $user, Project $project): bool { return $user->hasRole('admin') || $user->branch_id === $project->branch_id || $user->id === $project->manager_id; }
    public function create(User $user): bool { return $user->hasPermission('projects.create'); }
    public function update(User $user, Project $project): bool { return $user->hasRole('admin') || $user->id === $project->manager_id || $user->hasPermission('projects.update'); }
    public function delete(User $user, Project $project): bool { return $user->hasPermission('projects.delete'); }
    public function viewDashboard(User $user): bool { return $user->hasPermission('dashboard.view'); }
    public function viewReports(User $user): bool { return $user->hasPermission('reports.view'); }
}

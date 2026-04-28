<?php

namespace App\Domain\Dashboard\Http\Controllers;

use App\Domain\Dashboard\Services\DashboardService;
use App\Domain\Projects\Models\Project;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard) {}
    public function index(Request $request)
    {
        $this->authorize('viewDashboard', Project::class);
        $branchId = session('active_branch_id', $request->user()->branch_id);
        return view('modules.dashboard.index', ['stats' => $this->dashboard->kpis($branchId), 'projects' => $this->dashboard->tvProjects($branchId)]);
    }
}

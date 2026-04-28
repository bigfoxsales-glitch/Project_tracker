<?php

namespace App\Domain\Reports\Http\Controllers;

use App\Domain\Expenses\Models\Expense;
use App\Domain\Projects\Models\Project;
use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function index() { $this->authorize('viewReports', Project::class); return view('modules.reports.index', ['projects'=>Project::with(['customer','manager'])->paginate(20), 'expenses'=>Expense::approved()->sum('total_amount')]); }
}

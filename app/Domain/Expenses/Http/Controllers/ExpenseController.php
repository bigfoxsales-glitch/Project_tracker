<?php

namespace App\Domain\Expenses\Http\Controllers;

use App\Domain\Expenses\Http\Requests\StoreExpenseRequest;
use App\Domain\Expenses\Models\Expense;
use App\Domain\Expenses\Models\ExpenseCategory;
use App\Domain\Expenses\Services\ExpenseService;
use App\Domain\Projects\Models\Project;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function __construct(private readonly ExpenseService $expenses) {}
    public function index(Request $request) { $this->authorize('viewAny', Expense::class); return view('modules.expenses.index', ['expenses'=>Expense::with(['project.customer','category','submittedBy'])->latest()->paginate(15)]); }
    public function create(Request $request) { $this->authorize('create', Expense::class); return view('modules.expenses.create', ['projects'=>Project::active()->get(), 'categories'=>ExpenseCategory::active()->get(), 'projectId'=>$request->integer('project_id')]); }
    public function store(StoreExpenseRequest $request) { $project=Project::findOrFail($request->integer('project_id')); $expense=$this->expenses->create($project,$request->validated(),$request->user()); return redirect()->route('expenses.index')->with('success','Expense submitted.'); }
    public function approve(Request $request, Expense $expense) { $this->authorize('approve',$expense); $this->expenses->approve($expense,$request->user()); return back()->with('success','Expense approved.'); }
    public function reject(Request $request, Expense $expense) { $this->authorize('approve',$expense); $this->expenses->reject($expense,$request->user(),$request->input('reason','Rejected')); return back()->with('success','Expense rejected.'); }
}

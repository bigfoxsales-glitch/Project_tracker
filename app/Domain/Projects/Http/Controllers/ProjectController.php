<?php

namespace App\Domain\Projects\Http\Controllers;

use App\Domain\Projects\Http\Requests\StoreProjectRequest;
use App\Domain\Projects\Http\Requests\UpdateProjectRequest;
use App\Domain\Projects\Models\Customer;
use App\Domain\Projects\Models\Project;
use App\Domain\Projects\Services\ProjectService;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(private readonly ProjectService $projects) {}
    public function index(Request $request)
    {
        $this->authorize('viewAny', Project::class);
        $projects = Project::with(['customer','manager'])
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%")->orWhere('sales_order_number', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();
        return view('modules.projects.index', compact('projects'));
    }
    public function create() { $this->authorize('create', Project::class); return view('modules.projects.create', ['customers'=>Customer::active()->get(), 'managers'=>User::active()->get()]); }
    public function store(StoreProjectRequest $request) { $project=$this->projects->create($request->validated(), $request->user()); return redirect()->route('projects.show',$project)->with('success','Project created.'); }
    public function show(Project $project) { $this->authorize('view',$project); $project->load(['customer','manager','dailyUpdates','expenses.category']); return view('modules.projects.show', compact('project')); }
    public function edit(Project $project) { $this->authorize('update',$project); return view('modules.projects.edit', ['project'=>$project, 'customers'=>Customer::active()->get(), 'managers'=>User::active()->get()]); }
    public function update(UpdateProjectRequest $request, Project $project) { $this->projects->update($project,$request->validated(),$request->user()); return redirect()->route('projects.show',$project)->with('success','Project updated.'); }
    public function destroy(Request $request, Project $project) { $this->authorize('delete',$project); $project->update(['deleted_by'=>$request->user()->id]); $project->delete(); return redirect()->route('projects.index')->with('success','Project deleted.'); }
}

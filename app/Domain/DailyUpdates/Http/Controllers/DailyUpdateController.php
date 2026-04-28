<?php

namespace App\Domain\DailyUpdates\Http\Controllers;

use App\Domain\DailyUpdates\Http\Requests\StoreDailyUpdateRequest;
use App\Domain\DailyUpdates\Models\DailyUpdate;
use App\Domain\DailyUpdates\Services\DailyUpdateService;
use App\Domain\Projects\Models\Project;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DailyUpdateController extends Controller
{
    public function __construct(private readonly DailyUpdateService $updates) {}
    public function index(Request $request) { $this->authorize('viewAny', DailyUpdate::class); return view('modules.daily-updates.index', ['updates'=>DailyUpdate::with(['project.customer','submittedBy'])->latest()->paginate(15)]); }
    public function create(Project $project) { $this->authorize('create', DailyUpdate::class); return view('modules.daily-updates.create', compact('project')); }
    public function store(StoreDailyUpdateRequest $request, Project $project) { $this->updates->submit($project,$request->validated(),$request->user()); return redirect()->route('projects.show',$project)->with('success','Daily update submitted.'); }
}

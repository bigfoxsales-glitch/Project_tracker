<?php

namespace App\Domain\Projects\Http\Controllers\Api;

use App\Domain\Projects\Http\Resources\ProjectResource;
use App\Domain\Projects\Models\Project;
use App\Http\Controllers\Controller;

class ProjectApiController extends Controller
{
    public function index() { return ProjectResource::collection(Project::with('customer')->paginate(20)); }
    public function show(Project $project) { return new ProjectResource($project->load('customer')); }
}

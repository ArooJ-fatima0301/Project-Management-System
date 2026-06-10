<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Models\User;
use App\Services\ProjectService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(private ProjectService $projectService)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Project::class);

        $filters  = $request->only(['status', 'search', 'date_from', 'date_to']);
        $projects = $this->projectService->getProjectsForUser(auth()->user(), $filters);

        return view('projects.index', compact('projects', 'filters'));
    }

    public function create()
    {
        $this->authorize('create', Project::class);

        $members = User::role(['employee', 'manager'])
                       ->where('is_active', true)
                       ->orderBy('name')
                       ->get();

        return view('projects.create', compact('members'));
    }

    public function store(StoreProjectRequest $request)
    {
        $project = $this->projectService->createProject(
            $request->validated(),
            auth()->user()
        );

        return redirect()->route('projects.show', $project)
                         ->with('success', 'Project created successfully!');
    }

    public function show(Project $project, Request $request)
    {
        $this->authorize('view', $project);

        $project->load(['creator', 'members', 'tasks.assignee']);

        $tasks = $project->tasks()
            ->with('assignee')
            ->when($request->status,   fn($q) => $q->where('status', $request->status))
            ->when($request->priority, fn($q) => $q->where('priority', $request->priority))
            ->when($request->search,   fn($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('projects.show', compact('project', 'tasks'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);

        $members = User::role(['employee', 'manager'])
                       ->where('is_active', true)
                       ->orderBy('name')
                       ->get();

        return view('projects.edit', compact('project', 'members'));
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);

        // Status change detection and notification are handled inside ProjectService::updateProject
        $updated = $this->projectService->updateProject($project, $request->validated());

        return redirect()->route('projects.show', $updated)
                         ->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $project->delete();

        activity()->causedBy(auth()->user())
            ->performedOn($project)
            ->log('Deleted project');

        return redirect()->route('projects.index')
                         ->with('success', 'Project deleted successfully!');
    }
}

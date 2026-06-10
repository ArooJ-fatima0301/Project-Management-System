<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Services\ProjectService;

class ProjectApiController extends Controller
{
    public function __construct(private ProjectService $projectService)
    {
    }

    private function success($data, string $message = 'Success', int $code = 200)
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data], $code);
    }

    private function error(string $message, int $code = 400)
    {
        return response()->json(['success' => false, 'message' => $message], $code);
    }

    public function index()
    {
        $this->authorize('viewAny', Project::class);

        $filters  = request()->only(['status', 'search', 'date_from', 'date_to']);
        $paginated = $this->projectService->getProjectsForUser(auth()->user(), $filters);

        return $this->success([
            'projects'   => $paginated->items(),
            'pagination' => [
                'total'        => $paginated->total(),
                'per_page'     => $paginated->perPage(),
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
                'from'         => $paginated->firstItem(),
                'to'           => $paginated->lastItem(),
            ],
        ]);
    }

    public function store(StoreProjectRequest $request)
    {
        $project = $this->projectService->createProject(
            $request->validated(),
            auth()->user()
        );

        return $this->success($project->load(['creator', 'members']), 'Project created', 201);
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        return $this->success($project->load(['creator', 'members', 'tasks.assignee']));
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);

        $updated = $this->projectService->updateProject($project, $request->validated());

        return $this->success($updated->load(['creator', 'members']), 'Project updated');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        $project->delete();

        activity()->causedBy(auth()->user())
            ->performedOn($project)
            ->log('Deleted project via API');

        return $this->success(null, 'Project deleted');
    }
}

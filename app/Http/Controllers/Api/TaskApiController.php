<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Services\TaskService;

class TaskApiController extends Controller
{
    public function __construct(private TaskService $taskService)
    {
    }

    private function success($data, string $message = 'Success', int $code = 200)
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data], $code);
    }

    public function index()
    {
        $this->authorize('viewAny', Task::class);

        $filters   = request()->only(['status', 'priority', 'assigned_to', 'search', 'due_from', 'due_to']);
        $paginated = $this->taskService->getTasksForUser(auth()->user(), $filters);

        return $this->success([
            'tasks'      => $paginated->items(),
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

    public function store(StoreTaskRequest $request)
    {
        $task = $this->taskService->createTask($request->validated(), auth()->user());

        return $this->success($task->load(['project', 'assignee']), 'Task created', 201);
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);

        return $this->success($task->load(['project', 'assignee', 'creator']));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);
        $updated = $this->taskService->updateTask($task, $request->validated());

        return $this->success($updated->load(['project', 'assignee']), 'Task updated');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();

        activity()->causedBy(auth()->user())
            ->performedOn($task)
            ->log('Deleted task via API');

        return $this->success(null, 'Task deleted');
    }
}

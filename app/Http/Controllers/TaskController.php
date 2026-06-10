<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(private TaskService $taskService)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Task::class);

        $filters = $request->only(['status', 'priority', 'assigned_to', 'search', 'due_from', 'due_to']);
        $tasks   = $this->taskService->getTasksForUser(auth()->user(), $filters);
        $users   = User::role('employee')->orderBy('name')->get();

        return view('tasks.index', compact('tasks', 'filters', 'users'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', Task::class);

        // Get projects for the manager/admin
        if (auth()->user()->isAdmin()) {
            $projects = Project::where('status', '!=', 'cancelled')
                ->orderBy('name')
                ->get();
        } else {
            // Manager can create tasks only in their own projects
            $projects = Project::where('created_by', auth()->id())
                ->where('status', '!=', 'cancelled')
                ->orderBy('name')
                ->get();
        }

        // Get all active employees for assignment
        $employees = User::role('employee')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('tasks.create', compact('projects', 'employees'));
    }

    public function store(StoreTaskRequest $request)
    {
        $task = $this->taskService->createTask(
            $request->validated(),
            auth()->user()
        );

        return redirect()->route('tasks.show', $task)
                         ->with('success', 'Task created successfully!');
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);

        $task->load(['project', 'assignee', 'creator']);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);

        $employees = User::role('employee')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // Manager can only edit tasks in their own projects
        if (auth()->user()->isAdmin()) {
            $projects = Project::where('status', '!=', 'cancelled')
                ->orderBy('name')
                ->get();
        } else {
            $projects = Project::where('created_by', auth()->id())
                ->where('status', '!=', 'cancelled')
                ->orderBy('name')
                ->get();
        }

        return view('tasks.edit', compact('task', 'employees', 'projects'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);

        $this->taskService->updateTask($task, $request->validated());

        return redirect()->route('tasks.show', $task)
                         ->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        activity()->causedBy(auth()->user())
            ->performedOn($task)
            ->log('Deleted task');

        return redirect()->route('tasks.index')
                         ->with('success', 'Task deleted successfully!');
    }
}

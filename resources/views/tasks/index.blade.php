@extends('layouts.app')
@section('title', 'Tasks')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-semibold mb-0">Tasks</h4>
        <p class="text-muted small mb-0">Track and manage your tasks</p>
    </div>
    @can('create', App\Models\Task::class)
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>New Task
        </a>
    @endcan
</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Search tasks..."
                       value="{{ $filters['search'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach(['to_do','in_progress','completed'] as $s)
                        <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>
                            {{ ucfirst(str_replace('_', ' ', $s)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="priority" class="form-select">
                    <option value="">All Priorities</option>
                    @foreach(['low','medium','high'] as $p)
                        <option value="{{ $p }}" @selected(($filters['priority'] ?? '') === $p)>
                            {{ ucfirst($p) }}
                        </option>
                    @endforeach
                </select>
            </div>
            @if(!auth()->user()->isEmployee())
            <div class="col-md-2">
                <select name="assigned_to" class="form-select">
                    <option value="">All Assignees</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" @selected(($filters['assigned_to'] ?? '') == $u->id)>
                            {{ $u->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Due From</label>
                <input type="date" name="due_from" class="form-control" value="{{ $filters['due_from'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Due To</label>
                <input type="date" name="due_to" class="form-control" value="{{ $filters['due_to'] ?? '' }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary ms-1">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tasks Table --}}
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Project</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Assignee</th>
                    <th>Due Date</th>
                    <th>Est. Hours</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                <tr class="{{ $task->due_date < now() && $task->status !== 'completed' ? 'table-danger' : '' }}">
                    <td>
                        <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none fw-medium">
                            {{ $task->title }}
                        </a>
                    </td>
                    <td class="text-muted small">
                        <a href="{{ route('projects.show', $task->project) }}" class="text-decoration-none text-muted">
                            {{ $task->project->name }}
                        </a>
                    </td>
                    <td>
                        @php $priorityColors = ['high'=>'danger','medium'=>'warning','low'=>'success']; @endphp
                        <span class="badge bg-{{ $priorityColors[$task->priority] ?? 'secondary' }}">
                            {{ ucfirst($task->priority) }}
                        </span>
                    </td>
                    <td>
                        @php $statusColors = ['completed'=>'success','in_progress'=>'info','to_do'=>'secondary']; @endphp
                        <span class="badge bg-{{ $statusColors[$task->status] ?? 'secondary' }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </td>
                    <td>{{ $task->assignee?->name ?? '—' }}</td>
                    <td class="{{ $task->due_date < now() && $task->status !== 'completed' ? 'text-danger fw-semibold' : 'text-muted small' }}">
                        {{ $task->due_date->format('d M Y') }}
                        @if($task->due_date < now() && $task->status !== 'completed')
                            <span class="badge bg-danger ms-1">Overdue</span>
                        @endif
                    </td>
                    <td class="text-muted small">{{ $task->estimated_hours ? $task->estimated_hours . 'h' : '—' }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            @can('update', $task)
                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            @endcan
                            @can('delete', $task)
                                <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                      onsubmit="return confirm('Delete this task?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-check2-square fs-2 d-block mb-2 opacity-50"></i>
                        No tasks found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tasks->hasPages())
    <div class="card-footer bg-transparent d-flex justify-content-end">
        {{ $tasks->links() }}
    </div>
    @endif
</div>
@endsection

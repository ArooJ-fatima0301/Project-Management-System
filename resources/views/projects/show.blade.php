@extends('layouts.app')
@section('title', $project->name)
@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-start mb-4">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 class="fw-semibold mb-0">{{ $project->name }}</h4>
            <p class="text-muted small mb-0">{{ $project->description ?: 'No description provided.' }}</p>
        </div>
    </div>
    <div class="d-flex gap-2">
        @can('update', $project)
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
        @endcan
        @can('delete', $project)
            <form method="POST" action="{{ route('projects.destroy', $project) }}"
                  onsubmit="return confirm('Delete this project and all its tasks?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="bi bi-trash me-1"></i>Delete
                </button>
            </form>
        @endcan
    </div>
</div>

{{-- Info Cards --}}
<div class="row g-3 mb-4">
    @php
        $statusColors = [
            'active'    => 'success',
            'completed' => 'primary',
            'planning'  => 'info',
            'on_hold'   => 'warning',
            'cancelled' => 'secondary',
        ];
    @endphp
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Status</div>
                <span class="badge bg-{{ $statusColors[$project->status] ?? 'secondary' }} mt-1 text-capitalize">
                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Start Date</div>
                <div class="fw-semibold mt-1">{{ $project->start_date->format('d M Y') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">End Date</div>
                <div class="fw-semibold mt-1 @if($project->end_date < now() && $project->status !== 'completed') text-danger @endif">
                    {{ $project->end_date->format('d M Y') }}
                    @if($project->end_date < now() && $project->status !== 'completed')
                        <span class="badge bg-danger ms-1">Overdue</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Created By</div>
                <div class="fw-semibold mt-1">{{ $project->creator?->name ?? '—' }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Team Members --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-transparent border-0 pt-3 px-4">
        <h6 class="fw-semibold mb-0"><i class="bi bi-people me-2"></i>Team Members</h6>
    </div>
    <div class="card-body px-4 pb-4">
        @forelse($project->members as $member)
            <span class="badge bg-light text-dark border me-2 mb-2 px-3 py-2">
                {{ $member->name }}
                <span class="text-muted ms-1">({{ ucfirst($member->pivot->role_in_project) }})</span>
            </span>
        @empty
            <p class="text-muted mb-0">No team members assigned.</p>
        @endforelse
    </div>
</div>

{{-- Tasks --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent border-0 pt-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="fw-semibold mb-0"><i class="bi bi-check2-square me-2"></i>Tasks</h6>
        @can('create', App\Models\Task::class)
            <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg me-1"></i>New Task
            </a>
        @endcan
    </div>

    {{-- Task Filters --}}
    <div class="card-body border-bottom py-2 px-4">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search tasks..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['to_do','in_progress','completed'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>
                            {{ ucfirst(str_replace('_', ' ', $s)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="priority" class="form-select form-select-sm">
                    <option value="">All Priorities</option>
                    @foreach(['low','medium','high'] as $p)
                        <option value="{{ $p }}" @selected(request('priority') === $p)>{{ ucfirst($p) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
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
                    <td class="{{ $task->due_date < now() && $task->status !== 'completed' ? 'text-danger fw-semibold' : 'text-muted' }}">
                        {{ $task->due_date->format('d M Y') }}
                    </td>
                    <td class="text-muted">{{ $task->estimated_hours ? $task->estimated_hours . 'h' : '—' }}</td>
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
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="bi bi-check2-square fs-3 d-block mb-2 opacity-50"></i>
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

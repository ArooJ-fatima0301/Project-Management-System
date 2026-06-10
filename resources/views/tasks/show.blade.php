@extends('layouts.app')
@section('title', $task->title)
@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h4 class="fw-semibold mb-0">{{ $task->title }}</h4>
                <p class="text-muted small mb-0">Task Details</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center pt-3 px-4">
                <h6 class="fw-semibold mb-0">Task Information</h6>
                <div class="d-flex gap-2">
                    @can('update', $task)
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                    @endcan
                    @can('delete', $task)
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                              onsubmit="return confirm('Delete this task?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash me-1"></i>Delete
                            </button>
                        </form>
                    @endcan
                </div>
            </div>

            <div class="card-body px-4 pb-4">
                @if($task->description)
                    <div class="alert alert-light border mb-4">
                        <strong>Description:</strong><br>
                        {{ $task->description }}
                    </div>
                @endif

                @php
                    $priorityColors = ['high'=>'danger','medium'=>'warning','low'=>'success'];
                    $statusColors = ['completed'=>'success','in_progress'=>'info','to_do'=>'secondary'];
                @endphp

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small mb-1">Project</div>
                            <div class="fw-semibold">
                                <a href="{{ route('projects.show', $task->project) }}" class="text-decoration-none">
                                    {{ $task->project->name }}
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small mb-1">Assigned To</div>
                            <div class="fw-semibold">{{ $task->assignee?->name ?? '—' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small mb-1">Priority</div>
                            <span class="badge bg-{{ $priorityColors[$task->priority] ?? 'secondary' }} mt-1">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small mb-1">Status</div>
                            <span class="badge bg-{{ $statusColors[$task->status] ?? 'secondary' }} mt-1">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small mb-1">Due Date</div>
                            <div class="fw-semibold @if($task->due_date < now() && $task->status !== 'completed') text-danger @endif">
                                {{ $task->due_date->format('d M Y') }}
                                @if($task->due_date < now() && $task->status !== 'completed')
                                    <span class="badge bg-danger ms-1">Overdue</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small mb-1">Estimated Hours</div>
                            <div class="fw-semibold">{{ $task->estimated_hours ? $task->estimated_hours . ' hours' : '—' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small mb-1">Created By</div>
                            <div class="fw-semibold">{{ $task->creator?->name ?? '—' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small mb-1">Created At</div>
                            <div class="fw-semibold">{{ $task->created_at->format('d M Y, H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

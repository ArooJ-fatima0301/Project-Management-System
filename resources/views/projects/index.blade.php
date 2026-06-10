@extends('layouts.app')
@section('title', 'Projects')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-semibold mb-0">Projects</h4>
        <p class="text-muted small mb-0">Manage and track your projects</p>
    </div>
    @can('create', App\Models\Project::class)
        <a href="{{ route('projects.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>New Project
        </a>
    @endcan
</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Search projects..."
                       value="{{ $filters['search'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach(['planning','active','on_hold','completed','cancelled'] as $s)
                        <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>
                            {{ ucfirst(str_replace('_', ' ', $s)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Start From</label>
                <input type="date" name="date_from" class="form-control" value="{{ $filters['date_from'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">End To</label>
                <input type="date" name="date_to" class="form-control" value="{{ $filters['date_to'] ?? '' }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary ms-1">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Projects Table --}}
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th class="text-center">Tasks</th>
                    <th class="text-center">Members</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                <tr>
                    <td>
                        <a href="{{ route('projects.show', $project) }}" class="fw-medium text-decoration-none">
                            {{ $project->name }}
                        </a>
                        @if($project->description)
                            <div class="text-muted small text-truncate" style="max-width:250px">{{ $project->description }}</div>
                        @endif
                    </td>
                    <td>
                        @php
                            $statusColors = [
                                'active'    => 'success',
                                'completed' => 'primary',
                                'planning'  => 'info',
                                'on_hold'   => 'warning',
                                'cancelled' => 'secondary',
                            ];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$project->status] ?? 'secondary' }} text-capitalize">
                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                        </span>
                    </td>
                    <td class="text-muted small">{{ $project->start_date->format('d M Y') }}</td>
                    <td class="text-muted small
                        @if($project->end_date < now() && $project->status !== 'completed') text-danger fw-semibold @endif">
                        {{ $project->end_date->format('d M Y') }}
                    </td>
                    <td class="text-center">
                        <span class="badge bg-light text-dark border">{{ $project->tasks->count() }}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-light text-dark border">{{ $project->members->count() }}</span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            @can('update', $project)
                                <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            @endcan
                            @can('delete', $project)
                                <form method="POST" action="{{ route('projects.destroy', $project) }}"
                                      onsubmit="return confirm('Delete this project and all its tasks?')">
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
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-folder2-open fs-2 d-block mb-2 opacity-50"></i>
                        No projects found. @can('create', App\Models\Project::class)<a href="{{ route('projects.create') }}">Create one</a>.@endcan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($projects->hasPages())
    <div class="card-footer bg-transparent d-flex justify-content-end">
        {{ $projects->links() }}
    </div>
    @endif
</div>
@endsection

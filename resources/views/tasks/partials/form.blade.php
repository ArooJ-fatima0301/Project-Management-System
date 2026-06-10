@if(auth()->user()->isEmployee())
    {{-- Employees can only update their task status --}}
    <div class="mb-4">
        <label class="form-label fw-medium">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach(['to_do','in_progress','completed'] as $status)
                <option value="{{ $status }}" @selected(old('status', $task?->status) === $status)>
                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                </option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="alert alert-info small mb-4">
        <i class="bi bi-info-circle me-1"></i>
        As an employee, you can only update the status of your assigned tasks.
    </div>
@else
    {{-- Managers & Admins get the full form --}}
    <div class="mb-3">
        <label class="form-label fw-medium">Project <span class="text-danger">*</span></label>
        <select name="project_id" class="form-select @error('project_id') is-invalid @enderror" required>
            <option value="" disabled selected>-- Select a project --</option>
            @if($projects->count() > 0)
                @foreach($projects as $project)
                    <option value="{{ $project->id }}"
                            @selected((int) old('project_id', request('project_id', $task?->project_id)) === $project->id)>
                        {{ $project->name }} 
                        @if($project->status)
                            <span class="text-muted">({{ ucfirst($project->status) }})</span>
                        @endif
                    </option>
                @endforeach
            @else
                <option value="" disabled>No projects available</option>
            @endif
        </select>
        @error('project_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        @if($projects->count() === 0)
            <div class="alert alert-warning small mt-2 mb-0">
                <i class="bi bi-exclamation-triangle me-1"></i>
                You don't have any active projects. <a href="{{ route('projects.create') }}">Create a new project</a> first.
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label class="form-label fw-medium">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" value="{{ old('title', $task?->title) }}" required
               class="form-control @error('title') is-invalid @enderror"
               placeholder="Enter task title">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-medium">Description</label>
        <textarea name="description" rows="4"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Describe what needs to be done...">{{ old('description', $task?->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label fw-medium">Priority <span class="text-danger">*</span></label>
            <select name="priority" class="form-select @error('priority') is-invalid @enderror">
                @foreach(['low','medium','high'] as $priority)
                    <option value="{{ $priority }}" @selected(old('priority', $task?->priority ?? 'medium') === $priority)>
                        {{ ucfirst($priority) }}
                    </option>
                @endforeach
            </select>
            @error('priority')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-medium">Status <span class="text-danger">*</span></label>
            <select name="status" class="form-select @error('status') is-invalid @enderror">
                @foreach(['to_do','in_progress','completed'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $task?->status ?? 'to_do') === $status)>
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label fw-medium">Due Date <span class="text-danger">*</span></label>
            <input type="date" name="due_date"
                   value="{{ old('due_date', $task?->due_date?->format('Y-m-d')) }}" required
                   class="form-control @error('due_date') is-invalid @enderror">
            @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-medium">Estimated Hours</label>
            <input type="number" step="0.25" min="0" max="9999" name="estimated_hours"
                   value="{{ old('estimated_hours', $task?->estimated_hours) }}"
                   class="form-control @error('estimated_hours') is-invalid @enderror"
                   placeholder="e.g. 8.5">
            @error('estimated_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-medium">Assign Employee</label>
        <select name="assigned_to" class="form-select @error('assigned_to') is-invalid @enderror">
            <option value="">— No Assignment —</option>
            @if($employees->count() > 0)
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}"
                            @selected((int) old('assigned_to', $task?->assigned_to) === $employee->id)>
                        {{ $employee->name }}
                    </option>
                @endforeach
            @else
                <option value="" disabled>No active employees available</option>
            @endif
        </select>
        @error('assigned_to')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        @if($employees->count() === 0)
            <div class="alert alert-info small mt-2 mb-0">
                <i class="bi bi-info-circle me-1"></i>
                No active employees are available for assignment.
            </div>
        @endif
    </div>
@endif

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-check-lg me-1"></i>{{ $button }}
    </button>
    <a href="{{ $task ? route('tasks.show', $task) : route('tasks.index') }}"
       class="btn btn-outline-secondary px-4">Cancel</a>
</div>

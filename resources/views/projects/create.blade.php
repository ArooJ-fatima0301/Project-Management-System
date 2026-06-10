@extends('layouts.app')
@section('title', 'Create Project')
@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h4 class="fw-semibold mb-0">Create New Project</h4>
                <p class="text-muted small mb-0">Fill in the details below</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('projects.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-medium">Project Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Enter project name">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Description</label>
                        <textarea name="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Describe the project goals and scope...">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" value="{{ old('start_date') }}" required
                                   class="form-control @error('start_date') is-invalid @enderror">
                            @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">End Date <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" value="{{ old('end_date') }}" required
                                   class="form-control @error('end_date') is-invalid @enderror">
                            @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            @foreach(['planning','active','on_hold','completed','cancelled'] as $s)
                                <option value="{{ $s }}" @selected(old('status', 'planning') === $s)>
                                    {{ ucfirst(str_replace('_', ' ', $s)) }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Team Members</label>
                        <select name="members[]" multiple class="form-select @error('members') is-invalid @enderror"
                                style="height: 140px;">
                            @if($members->count() > 0)
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}"
                                            @selected(in_array($member->id, old('members', [])))>
                                        {{ $member->name }} ({{ ucfirst($member->getRoleNames()->first()) }})
                                    </option>
                                @endforeach
                            @else
                                <option value="" disabled>No team members available</option>
                            @endif
                        </select>
                        <div class="form-text">Hold Ctrl / Cmd to select multiple members</div>
                        @error('members')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        @if($members->count() === 0)
                            <div class="alert alert-info small mt-2 mb-0">
                                <i class="bi bi-info-circle me-1"></i>
                                No team members are available yet. Create employees first.
                            </div>
                        @endif
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-plus-lg me-1"></i>Create Project
                        </button>
                        <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

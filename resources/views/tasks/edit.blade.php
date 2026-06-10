@extends('layouts.app')
@section('title', 'Edit Task')
@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h4 class="fw-semibold mb-0">Edit Task</h4>
                <p class="text-muted small mb-0">{{ $task->title }}</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('tasks.update', $task) }}">
                    @csrf
                    @method('PUT')
                    @include('tasks.partials.form', ['task' => $task, 'button' => 'Update Task'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'User Management')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-semibold mb-0">User Management</h4>
        <p class="text-muted small mb-0">Manage accounts and roles</p>
    </div>
</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control"
                       placeholder="Search by name or email..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">All roles</option>
                    <option value="admin"    @selected(request('role') === 'admin')>Admin</option>
                    <option value="manager"  @selected(request('role') === 'manager')>Manager</option>
                    <option value="employee" @selected(request('role') === 'employee')>Employee</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary ms-1">
                    <i class="bi bi-x-circle me-1"></i>Clear
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Verified</th>
                    <th>Joined</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-circle bg-primary text-white">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="fw-medium">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="text-muted">{{ $user->email }}</td>
                    <td>
                        @php $roleBadges = ['admin' => 'danger', 'manager' => 'warning', 'employee' => 'success']; @endphp
                        <span class="badge bg-{{ $roleBadges[$user->role] ?? 'secondary' }} text-capitalize">
                            {{ $user->role ?? 'No role' }}
                        </span>
                    </td>
                    <td>
                        @if($user->is_active)
                            <span class="badge bg-success-subtle text-success border border-success">
                                <i class="bi bi-circle-fill me-1" style="font-size:8px"></i>Active
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger">
                                <i class="bi bi-circle-fill me-1" style="font-size:8px"></i>Inactive
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($user->email_verified_at)
                            <span class="text-success" title="{{ $user->email_verified_at->format('d M Y') }}">
                                <i class="bi bi-check-circle-fill"></i> Verified
                            </span>
                        @else
                            <span class="text-warning">
                                <i class="bi bi-clock"></i> Pending
                            </span>
                        @endif
                    </td>
                    <td class="text-muted small">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            @if($user->id !== auth()->id())
                                {{-- Toggle Active/Inactive --}}
                                <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                            class="btn btn-sm {{ $user->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                            title="{{ $user->is_active ? 'Deactivate user' : 'Activate user' }}">
                                        <i class="bi bi-{{ $user->is_active ? 'pause-circle' : 'play-circle' }}"></i>
                                        {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>

                                {{-- Delete --}}
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline"
                                      onsubmit="return confirm('Permanently delete {{ addslashes($user->name) }}? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-2 d-block mb-2 opacity-50"></i>
                        No users found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="card-footer bg-transparent d-flex justify-content-end">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection

@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

{{-- Header --}}
<div class="mb-4">
    <h4 class="fw-semibold mb-0">Dashboard</h4>
    <p class="text-muted small">Welcome back, {{ auth()->user()->name }}!</p>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    @php
        $cards = [
            ['label' => 'Total Projects',     'value' => $totalProjects,     'icon' => 'bi-folder2-open',        'color' => 'primary',  'route' => route('projects.index')],
            ['label' => 'Active Projects',    'value' => $activeProjects,    'icon' => 'bi-play-circle',         'color' => 'info',     'route' => route('projects.index', ['status' => 'active'])],
            ['label' => 'Completed Projects', 'value' => $completedProjects, 'icon' => 'bi-check2-circle',       'color' => 'success',  'route' => route('projects.index', ['status' => 'completed'])],
            ['label' => 'Pending Tasks',      'value' => $pendingTasks,      'icon' => 'bi-hourglass-split',     'color' => 'warning',  'route' => route('tasks.index')],
            ['label' => 'Completed Tasks',    'value' => $completedTasks,    'icon' => 'bi-check-square',        'color' => 'success',  'route' => route('tasks.index', ['status' => 'completed'])],
            ['label' => 'Overdue Tasks',      'value' => $overdueTasks,      'icon' => 'bi-exclamation-triangle','color' => 'danger',   'route' => route('tasks.index')],
        ];
    @endphp

    @foreach($cards as $card)
    <div class="col-6 col-md-4 col-xl-2">
        <a href="{{ $card['route'] }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 card-hover">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small">{{ $card['label'] }}</span>
                        <i class="bi {{ $card['icon'] }} text-{{ $card['color'] }}" style="font-size:1.2rem"></i>
                    </div>
                    <div class="fs-3 fw-semibold text-{{ $card['color'] }}">{{ $card['value'] }}</div>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>

<div class="row g-4">
    {{-- Team Productivity (admins and managers only) --}}
    @if(!auth()->user()->isEmployee())
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-3 px-4">
                <h6 class="fw-semibold mb-0">
                    <i class="bi bi-graph-up-arrow me-2 text-primary"></i>Team Productivity
                </h6>
            </div>
            <div class="card-body px-4 pb-4">
                @if($teamProductivity->isEmpty())
                    <p class="text-muted text-center py-3">No team data available yet.</p>
                @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Employee</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Done</th>
                                <th>Completion Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teamProductivity as $member)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-circle bg-primary text-white">
                                            {{ strtoupper(substr($member->name, 0, 1)) }}
                                        </div>
                                        <span class="fw-medium">{{ $member->name }}</span>
                                    </div>
                                </td>
                                <td class="text-center">{{ $member->total_tasks }}</td>
                                <td class="text-center">{{ $member->completed_tasks }}</td>
                                <td style="min-width:140px">
                                    @php
                                        $rate = $member->total_tasks > 0
                                            ? round($member->completed_tasks / $member->total_tasks * 100)
                                            : 0;
                                        $barColor = $rate >= 70 ? 'success' : ($rate >= 40 ? 'warning' : 'danger');
                                    @endphp
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height:6px">
                                            <div class="progress-bar bg-{{ $barColor }}"
                                                 role="progressbar"
                                                 style="width:{{ $rate }}%"
                                                 aria-valuenow="{{ $rate }}"
                                                 aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <small class="text-muted">{{ $rate }}%</small>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- Recent Activity --}}
    <div class="col-lg-{{ !auth()->user()->isEmployee() ? '5' : '12' }}">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-3 px-4">
                <h6 class="fw-semibold mb-0">
                    <i class="bi bi-activity me-2 text-secondary"></i>Recent Activity
                </h6>
            </div>
            <div class="card-body px-4 pb-4" style="max-height:420px;overflow-y:auto">
                @forelse($recentActivity ?? [] as $log)
                <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                    <div class="rounded-circle bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:34px;height:34px">
                        <i class="bi bi-activity text-secondary" style="font-size:14px"></i>
                    </div>
                    <div>
                        <div class="small fw-medium">{{ $log->description }}</div>
                        <div class="text-muted" style="font-size:12px">
                            {{ $log->causer?->name ?? 'System' }} &middot; {{ $log->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-muted small text-center py-3">No recent activity yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    .card-hover:hover { transform: translateY(-2px); transition: transform 0.15s ease; }
</style>
@endsection

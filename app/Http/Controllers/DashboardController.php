<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService)
    {
    }

    public function index()
    {
        $user  = auth()->user();
        $stats = $this->dashboardService->getStats($user);

        $totalProjects     = $stats['total_projects'];
        $activeProjects    = $stats['active_projects'];
        $completedProjects = $stats['completed_projects'];
        $pendingTasks      = $stats['pending_tasks'];
        $completedTasks    = $stats['completed_tasks'];
        $overdueTasks      = $stats['overdue_tasks'];
        $teamProductivity  = $stats['team_productivity'];

        $recentActivity = Activity::with('causer')
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'totalProjects', 'activeProjects', 'completedProjects',
            'pendingTasks', 'completedTasks', 'overdueTasks',
            'teamProductivity', 'recentActivity'
        ));
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;

class DashboardApiController extends Controller
{
    public function __construct(private DashboardService $dashboardService)
    {
    }

    public function index()
    {
        $stats = $this->dashboardService->getStats(auth()->user());

        return response()->json([
            'success' => true,
            'message' => 'Dashboard statistics',
            'data'    => $stats,
        ]);
    }
}

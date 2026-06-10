<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectApiController;
use App\Http\Controllers\Api\TaskApiController;
use App\Http\Controllers\Api\DashboardApiController;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Configure rate limiters
RateLimiter::for('api', function (Request $request) {
    return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
});

RateLimiter::for('api-auth', function (Request $request) {
    return Limit::perMinute(10)->by($request->ip());
});

// Public API routes (no auth needed)
Route::prefix('v1')->name('api.v1.')->group(function () {

    // Auth (rate-limited)
    Route::middleware('throttle:api-auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login',    [AuthController::class, 'login']);
    });

    // Protected API routes
    Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me',      [AuthController::class, 'me']);

        // Projects
        Route::apiResource('projects', ProjectApiController::class);

        // Tasks
        Route::apiResource('tasks', TaskApiController::class);

        // Dashboard stats
        Route::get('dashboard', [DashboardApiController::class, 'index']);
    });
});

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Project Management System') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d6a9f 50%, #1a2e4a 100%);
            min-height: 100vh;
        }
        .auth-card {
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        .auth-brand .bi-kanban {
            font-size: 2rem;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 py-4">

    <div class="w-100" style="max-width: 440px; padding: 0 1rem;">

        {{-- Brand --}}
        <div class="text-center mb-4 auth-brand">
            <div class="text-white mb-2">
                <i class="bi bi-kanban"></i>
            </div>
            <h4 class="text-white fw-bold mb-0">Project Management System</h4>
            <p class="text-white-50 small">Collaborate. Track. Deliver.</p>
        </div>

        {{-- Card --}}
        <div class="card border-0 auth-card">
            <div class="card-body p-4">
                {{ $slot }}
            </div>
        </div>

        <p class="text-center text-white-50 small mt-3">
            &copy; {{ date('Y') }} PMS. All rights reserved.
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

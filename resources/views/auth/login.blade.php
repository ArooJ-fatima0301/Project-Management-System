<x-guest-layout>
    <h5 class="fw-bold mb-1">Welcome back</h5>
    <p class="text-muted small mb-4">Sign in to your account</p>

    {{-- Session Status (e.g. password reset confirmation) --}}
    @if (session('status'))
        <div class="alert alert-success small py-2 mb-3">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label fw-medium">Email Address</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input id="email" type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="you@example.com"
                       required autofocus autocomplete="username">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label fw-medium mb-0">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small text-primary">Forgot password?</a>
                @endif
            </div>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Your password"
                       required autocomplete="current-password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Remember Me --}}
        <div class="mb-4">
            <div class="form-check">
                <input id="remember_me" type="checkbox" name="remember"
                       class="form-check-input">
                <label for="remember_me" class="form-check-label small text-muted">
                    Keep me signed in
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
        </button>

        <hr class="my-3">

        <p class="text-center text-muted small mb-0">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-primary fw-medium">Register here</a>
        </p>

        {{-- Demo credentials hint --}}
        <div class="alert alert-light border mt-3 mb-0 small">
            <strong><i class="bi bi-info-circle me-1"></i>Demo accounts:</strong>
            <div class="mt-1 text-muted">
                <div><span class="badge bg-danger me-1">Admin</span> admin@pms.com</div>
                <div><span class="badge bg-warning text-dark me-1">Manager</span> manager@pms.com</div>
                <div><span class="badge bg-success me-1">Employee</span> alice@pms.com</div>
                <div class="mt-1">Password: <code>password</code></div>
            </div>
        </div>
    </form>
</x-guest-layout>

<x-guest-layout>
    <h5 class="fw-bold mb-1">Forgot your password?</h5>
    <p class="text-muted small mb-4">
        Enter your email address and we'll send you a link to reset your password.
    </p>

    @if (session('status'))
        <div class="alert alert-success small py-2 mb-3">
            <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label fw-medium">Email Address</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input id="email" type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="you@example.com"
                       required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-send me-2"></i>Send Reset Link
        </button>

        <hr class="my-3">

        <p class="text-center text-muted small mb-0">
            <a href="{{ route('login') }}" class="text-primary fw-medium">
                <i class="bi bi-arrow-left me-1"></i>Back to login
            </a>
        </p>
    </form>
</x-guest-layout>

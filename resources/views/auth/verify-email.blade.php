<x-guest-layout>
    <div class="text-center mb-4">
        <i class="bi bi-envelope-check text-primary" style="font-size: 3rem;"></i>
        <h5 class="fw-bold mt-2 mb-1">Verify your email</h5>
        <p class="text-muted small">
            Thanks for signing up! Please click the verification link we sent to your email address.
            If you didn't receive it, click below to resend.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small py-2 mb-3">
            <i class="bi bi-check-circle me-1"></i>
            A new verification link has been sent to your email address.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
        @csrf
        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-send me-2"></i>Resend Verification Email
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary w-100">
            <i class="bi bi-box-arrow-right me-2"></i>Log Out
        </button>
    </form>
</x-guest-layout>

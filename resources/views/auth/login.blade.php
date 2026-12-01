@extends('layouts.guest')

@section('content')
    <h3 class="fw-bold mb-1">Login</h3>
    <p class="text-muted small mb-4">Enter your credentials to login to your account</p>

    @if ($errors->any())
        <div class="alert alert-danger py-2 small">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control py-2" placeholder="doctor@citycare.com" required autofocus>
        </div>

        <div class="mb-2">
            <label class="form-label small fw-semibold">Password</label>
            <input type="password" name="password" class="form-control py-2" placeholder="••••••••••••••••" required>
        </div>

        <div class="text-end mb-4">
            <a href="{{ route('password.request') }}" class="small text-success fw-semibold text-decoration-none">Forgot Password?</a>
        </div>

        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold rounded-2 mb-3">
            Sign In
        </button>

        <p class="text-center small text-muted mb-0">
            Don't have an account? <a href="{{ route('register') }}" class="text-success fw-semibold text-decoration-none">Sign Up</a>
        </p>
    </form>
@endsection

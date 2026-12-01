@extends('layouts.guest')
@section('welcome_heading', 'Join CityCare!')
@section('welcome_title', 'Create Your Patient Account')
@section('welcome_text', 'Register today to book appointments, view prescriptions, and track your visits.')

@section('content')
    <h3 class="fw-bold mb-1">Register</h3>
    <p class="text-muted small mb-4">Enter your details to create a new account</p>

    @if ($errors->any())
        <div class="alert alert-danger py-2 small">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label small fw-semibold">Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control py-2" placeholder="e.g. Asma Abukar" required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control py-2" placeholder="patient@citycare.com" required>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-semibold">Password</label>
            <input type="password" name="password" class="form-control py-2" placeholder="••••••••••••••••" required>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-semibold">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control py-2" placeholder="••••••••••••••••" required>
        </div>

        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold rounded-2 mb-3">
            Sign Up
        </button>

        <p class="text-center small text-muted mb-0">
            Already have an account? <a href="{{ route('login') }}" class="text-success fw-semibold text-decoration-none">Sign In</a>
        </p>
    </form>
@endsection

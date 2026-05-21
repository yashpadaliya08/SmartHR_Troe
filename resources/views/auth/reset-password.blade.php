@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
<div class="auth-card">
    <div class="auth-brand">
        <div class="auth-brand-icon">
            <i class="bi bi-shield-check"></i>
        </div>
        <h1>New Password</h1>
        <p class="mt-2 text-muted">Create a strong password that is at least 8 characters long.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger d-flex align-items-center mb-3 fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2" style="font-size: 16px;"></i>
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" id="resetForm">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label class="form-label text-dark fw-semibold small mb-2" for="emailInput">Email Address</label>
            <div class="input-group">
                <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;">
                    <i class="bi bi-envelope"></i>
                </span>
                <input type="email" name="email" id="emailInput" class="form-control border-start-0 bg-light" 
                       value="{{ $email ?? old('email') }}" readonly required
                       style="border-radius: 0 10px 10px 0;">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label text-dark fw-semibold small mb-2" for="passwordInput">New Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;">
                    <i class="bi bi-lock"></i>
                </span>
                <input type="password" name="password" id="passwordInput" class="form-control border-start-0" 
                       placeholder="••••••••" required autofocus
                       style="border-radius: 0 10px 10px 0;">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label text-dark fw-semibold small mb-2" for="passwordConfirmInput">Confirm Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;">
                    <i class="bi bi-lock-fill"></i>
                </span>
                <input type="password" name="password_confirmation" id="passwordConfirmInput" class="form-control border-start-0" 
                       placeholder="••••••••" required
                       style="border-radius: 0 10px 10px 0;">
            </div>
        </div>

        <button type="submit" class="btn-login mb-3">
            <i class="bi bi-check-circle-fill me-2"></i>Update Password
        </button>
    </form>

    <div class="auth-footer">
        <p>© {{ date('Y') }} Troe System — SmartHR v1.0</p>
    </div>
</div>
@endsection

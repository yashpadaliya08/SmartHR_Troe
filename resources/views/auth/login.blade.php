@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
<div class="auth-card">
    <div class="auth-brand">
        <div class="auth-brand-icon">
            <i class="bi bi-grid-3x3-gap-fill"></i>
        </div>
        <h1>SmartHR</h1>
        <p>Enterprise HRMS Platform</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger d-flex align-items-center mb-3 fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2" style="font-size: 16px;"></i>
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="emailInput">Email Address</label>
            <div class="input-group">
                <span class="input-group-text" style="border-radius: 10px 0 0 10px;">
                    <i class="bi bi-envelope"></i>
                </span>
                <input type="email" name="email" id="emailInput" class="form-control" value="{{ old('email') }}"
                       placeholder="admin@troesystem.com" required autofocus
                       style="border-radius: 0 10px 10px 0;">
            </div>
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label mb-0" for="passwordInput">Password</label>
                <a href="{{ route('password.request') }}" style="font-size: 12px; color: var(--smarthr-primary); text-decoration: none; font-weight: 600;">Forgot Password?</a>
            </div>
            <div class="input-group">
                <span class="input-group-text" style="border-radius: 10px 0 0 10px;">
                    <i class="bi bi-lock"></i>
                </span>
                <input type="password" name="password" id="passwordInput" class="form-control"
                       placeholder="••••••••" required
                       style="border-radius: 0 10px 10px 0;">
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember" style="cursor: pointer;">
                <label class="form-check-label" for="remember" style="font-size: 13px; color: var(--smarthr-text); cursor: pointer; font-weight: 500;">Remember me</label>
            </div>
        </div>

        <button type="submit" class="btn-login mb-4">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
        </button>
    </form>

    <!-- Quick Credentials Helper for Development -->
    <div class="border-top pt-3 mt-2">
        <div class="text-center mb-2" style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--smarthr-text-muted); letter-spacing: 0.5px;">
            Quick Login Demo Accounts
        </div>
        <div class="d-flex gap-2 justify-content-center">
            <button type="button" class="btn btn-sm btn-secondary" onclick="quickFill('admin@troesystem.com', 'admin123')" style="font-size: 11.5px; padding: 6px 12px; border-radius: 8px;">
                <i class="bi bi-shield-lock me-1"></i> Admin
            </button>
            <button type="button" class="btn btn-sm btn-secondary" onclick="quickFill('hr@troesystem.com', 'hr123456')" style="font-size: 11.5px; padding: 6px 12px; border-radius: 8px;">
                <i class="bi bi-person-workspace me-1"></i> HR Manager
            </button>
        </div>
    </div>

    <div class="auth-footer">
        <p>© {{ date('Y') }} Troe System — SmartHR v1.0</p>
    </div>
</div>

<script>
    function quickFill(email, password) {
        document.getElementById('emailInput').value = email;
        document.getElementById('passwordInput').value = password;
        // Optional auto-submit if desired, but letting the user click is safer for review
    }
</script>
@endsection

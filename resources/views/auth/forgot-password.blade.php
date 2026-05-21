@extends('layouts.auth')

@section('title', 'Reset Your Password')

@section('content')
<div class="auth-card" id="forgotCard">
    @if(session('status'))
        <!-- SUCCESS / SENT STATE -->
        <div class="text-center py-4" id="sentState">
            <div class="success-checkmark mb-4">
                <div class="checkmark-circle">
                    <i class="bi bi-patch-check-fill text-success fs-1 animate-scale"></i>
                </div>
            </div>
            <h2 class="h4 font-outfit text-dark mb-2">Reset Link Sent!</h2>
            <p class="text-muted small mb-4">
                We've sent a secure password reset link to your email address:<br>
                <strong class="text-dark">{{ session('email') ?? old('email') }}</strong>
            </p>
            
            <div class="alert alert-info small text-start border-0 bg-light py-2 px-3 mb-4 d-flex align-items-center gap-2">
                <i class="bi bi-info-circle text-primary"></i>
                <span>Check the Laravel logs at <code>storage/logs/laravel.log</code> to fetch the generated reset URL.</span>
            </div>

            <!-- Resend Form with Cooldown -->
            <form method="POST" action="{{ route('password.email') }}" id="resendForm" class="mb-4">
                @csrf
                <input type="hidden" name="email" value="{{ session('email') ?? old('email') }}">
                <button type="submit" class="btn btn-outline-primary btn-sm w-100 py-2 rounded-3 fw-bold" id="btnResend" disabled>
                    Resend Email (<span id="cooldownTimer">60</span>s)
                </button>
            </form>

            <a href="{{ route('login') }}" class="btn btn-primary w-100 py-2 rounded-3 fw-semibold">
                <i class="bi bi-arrow-left me-2"></i>Back to Sign In
            </a>
        </div>
    @else
        <!-- DEFAULT EMAIL FORM STATE -->
        <div class="auth-brand">
            <div class="auth-brand-icon">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h1>Reset Password</h1>
            <p class="mt-2 text-muted">Enter your registered email address to receive your secure reset link.</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger d-flex align-items-center mb-3 fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2" style="font-size: 16px;"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" id="forgotForm">
            @csrf
            <div class="mb-4">
                <label class="form-label text-dark fw-semibold small mb-2" for="emailInput">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input type="email" name="email" id="emailInput" class="form-control border-start-0" 
                           value="{{ old('email') }}" placeholder="Enter your email address" required autofocus
                           style="border-radius: 0 10px 10px 0;">
                </div>
            </div>

            <button type="submit" class="btn-login mb-4">
                <i class="bi bi-send-fill me-2"></i>Send Reset Link
            </button>
            
            <div class="text-center">
                <a href="{{ route('login') }}" class="text-decoration-none small text-primary fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i>Back to Login
                </a>
            </div>
        </form>
    @endif

    <div class="auth-footer">
        <p>© {{ date('Y') }} Troe System — SmartHR v1.0</p>
    </div>
</div>

<style>
/* Scale-up animation for checkmark */
.animate-scale {
    animation: scaleUp 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    transform: scale(0);
    display: inline-block;
}

@keyframes scaleUp {
    to { transform: scale(1); }
}

.success-checkmark {
    display: flex;
    justify-content: center;
    align-items: center;
}
.checkmark-circle {
    width: 72px;
    height: 72px;
    background-color: rgba(16, 185, 129, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

@if(session('status'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let count = 60;
        const timerText = document.getElementById("cooldownTimer");
        const resendBtn = document.getElementById("btnResend");
        
        const countdown = setInterval(function() {
            count--;
            timerText.innerText = count;
            
            if (count <= 0) {
                clearInterval(countdown);
                resendBtn.disabled = false;
                resendBtn.innerText = "Resend Email";
            }
        }, 1000);
    });
</script>
@endif
@endsection

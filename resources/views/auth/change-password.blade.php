@extends('layouts.app')

@section('title', 'Change Password — SmartHR')

@push('styles')
<style>
    .password-strength-bar {
        height: 4px;
        border-radius: 4px;
        background: #e2e8f0;
        overflow: hidden;
        margin-top: 6px;
    }
    .password-strength-fill {
        height: 100%;
        border-radius: 4px;
        width: 0%;
        transition: width 0.4s ease, background 0.4s ease;
    }
    .strength-weak   { width: 25%; background: #ef4444; }
    .strength-fair   { width: 50%; background: #f59e0b; }
    .strength-good   { width: 75%; background: #3b82f6; }
    .strength-strong { width: 100%; background: #10b981; }
    .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--smarthr-text-muted);
        cursor: pointer;
        font-size: 16px;
        padding: 0;
        line-height: 1;
    }
    .toggle-password:hover { color: var(--smarthr-primary); }
</style>
@endpush

@section('content')
<div class="fade-in d-flex justify-content-center">
    <div style="width: 100%; max-width: 520px;">

        {{-- Header --}}
        <div class="page-header">
            <div>
                <h1 class="h2 display-font mb-1">Change Password</h1>
                <div class="breadcrumb-custom">
                    <i class="bi bi-house-door"></i>
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                    <span class="text-muted">Change Password</span>
                </div>
            </div>
        </div>

        {{-- Card --}}
        <div class="smarthr-card shadow-sm" style="border-radius: var(--smarthr-radius-lg); overflow: hidden;">
            {{-- Card Header --}}
            <div style="background: linear-gradient(135deg, #4f46e5, #7c3aed); padding: 24px 28px;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:50px;height:50px;border-radius:14px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;font-size:22px;color:white;">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-white" style="font-size: 16px;">Update Your Password</div>
                        <div style="font-size: 12.5px; color: rgba(255,255,255,0.75);">Logged in as {{ auth()->user()->name }}</div>
                    </div>
                </div>
            </div>

            <div class="p-4">
                {{-- Success alert --}}
                @if(session('success'))
                    <div class="alert alert-success d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('password.update') }}" method="POST" id="changePasswordForm">
                    @csrf

                    {{-- Current Password --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Current Password <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <input type="password" name="current_password" id="currentPassword"
                                   class="form-control pe-5 @error('current_password') is-invalid @enderror"
                                   placeholder="Enter your current password" required autofocus>
                            <button type="button" class="toggle-password" onclick="togglePass('currentPassword', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- New Password --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">New Password <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <input type="password" name="password" id="newPassword"
                                   class="form-control pe-5 @error('password') is-invalid @enderror"
                                   placeholder="At least 8 characters" required oninput="checkStrength(this.value)">
                            <button type="button" class="toggle-password" onclick="togglePass('newPassword', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        {{-- Strength bar --}}
                        <div class="password-strength-bar">
                            <div class="password-strength-fill" id="strengthFill"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted" id="strengthLabel" style="font-size: 11px;"></small>
                            <small class="text-muted" style="font-size: 11px;">Min. 8 characters</small>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Confirm New Password --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Confirm New Password <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <input type="password" name="password_confirmation" id="confirmPassword"
                                   class="form-control pe-5"
                                   placeholder="Re-enter new password" required oninput="checkMatch()">
                            <button type="button" class="toggle-password" onclick="togglePass('confirmPassword', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <small id="matchMsg" class="d-none" style="font-size: 11px;"></small>
                    </div>

                    {{-- Rules checklist --}}
                    <div class="bg-light rounded-3 p-3 mb-4" style="font-size: 12.5px;">
                        <div class="fw-semibold mb-2 text-dark">Password Requirements</div>
                        <div id="rule-length"  class="rule-item text-muted"><i class="bi bi-x-circle me-1"></i>At least 8 characters</div>
                        <div id="rule-upper"   class="rule-item text-muted"><i class="bi bi-x-circle me-1"></i>One uppercase letter</div>
                        <div id="rule-number"  class="rule-item text-muted"><i class="bi bi-x-circle me-1"></i>One number</div>
                        <div id="rule-special" class="rule-item text-muted"><i class="bi bi-x-circle me-1"></i>One special character (@$!%*?&)</div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-smarthr flex-grow-1 shadow-sm" id="submitBtn">
                            <i class="bi bi-shield-check me-1"></i> Change Password
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary shadow-sm">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePass(fieldId, btn) {
    const field = document.getElementById(fieldId);
    const icon  = btn.querySelector('i');
    if (field.type === 'password') {
        field.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        field.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

function checkStrength(val) {
    const fill  = document.getElementById('strengthFill');
    const label = document.getElementById('strengthLabel');
    const rules = {
        length:  val.length >= 8,
        upper:   /[A-Z]/.test(val),
        number:  /[0-9]/.test(val),
        special: /[@$!%*?&]/.test(val),
    };

    // Update rule checklist
    updateRule('rule-length',  rules.length,  'At least 8 characters');
    updateRule('rule-upper',   rules.upper,   'One uppercase letter');
    updateRule('rule-number',  rules.number,  'One number');
    updateRule('rule-special', rules.special, 'One special character (@$!%*?&)');

    const score = Object.values(rules).filter(Boolean).length;
    fill.className = 'password-strength-fill';
    if (!val) { fill.style.width = '0'; label.textContent = ''; return; }

    const levels = ['', 'strength-weak', 'strength-fair', 'strength-good', 'strength-strong'];
    const texts  = ['', 'Weak', 'Fair', 'Good', 'Strong 💪'];
    const colors = ['', '#ef4444', '#f59e0b', '#3b82f6', '#10b981'];
    fill.classList.add(levels[score]);
    label.textContent = texts[score];
    label.style.color = colors[score];
}

function updateRule(id, pass, text) {
    const el = document.getElementById(id);
    el.innerHTML = pass
        ? `<i class="bi bi-check-circle-fill me-1 text-success"></i><span class="text-success">${text}</span>`
        : `<i class="bi bi-x-circle me-1"></i>${text}`;
}

function checkMatch() {
    const newPw  = document.getElementById('newPassword').value;
    const conPw  = document.getElementById('confirmPassword').value;
    const msg    = document.getElementById('matchMsg');
    if (!conPw) { msg.classList.add('d-none'); return; }
    msg.classList.remove('d-none');
    if (newPw === conPw) {
        msg.innerHTML = '<i class="bi bi-check-circle-fill text-success me-1"></i><span class="text-success">Passwords match</span>';
    } else {
        msg.innerHTML = '<i class="bi bi-x-circle-fill text-danger me-1"></i><span class="text-danger">Passwords do not match</span>';
    }
}

// AJAX submit for smoother UX
$('#changePasswordForm').on('submit', function(e) {
    e.preventDefault();
    const btn = $('#submitBtn');
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Updating...');

    $.ajax({
        url:  $(this).attr('action'),
        type: 'POST',
        data: $(this).serialize(),
        success: function(res) {
            if (res.success) {
                showPremiumToast(res.message, 'success');
                $('#changePasswordForm')[0].reset();
                document.getElementById('strengthFill').className = 'password-strength-fill';
                document.getElementById('strengthLabel').textContent = '';
                ['rule-length','rule-upper','rule-number','rule-special'].forEach(id => {
                    const el = document.getElementById(id);
                    const text = el.textContent.replace(/^[✓✗] /, '');
                    el.innerHTML = `<i class="bi bi-x-circle me-1"></i>${el.textContent}`;
                });
            }
        },
        error: function(xhr) {
            const errors = xhr.responseJSON?.errors;
            if (errors) {
                Object.values(errors).flat().forEach(msg => showPremiumToast(msg, 'danger'));
            } else {
                showPremiumToast(xhr.responseJSON?.message || 'Failed to change password', 'danger');
            }
        },
        complete: function() {
            btn.prop('disabled', false).html('<i class="bi bi-shield-check me-1"></i> Change Password');
        }
    });
});
</script>
@endpush

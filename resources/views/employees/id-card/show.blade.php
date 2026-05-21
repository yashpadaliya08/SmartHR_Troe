@extends('layouts.app')

@section('title', $employee->full_name . ' — ID Card — SmartHR')

@push('styles')
<style>
    /* ===== Premium Centered Card View Styles ===== */
    .card-preview-wrapper {
        max-width: 500px;
        margin: 40px auto;
        perspective: 1500px;
    }

    .glass-preview-card {
        background: var(--smarthr-card-bg);
        border: 1px solid var(--smarthr-border);
        border-radius: var(--smarthr-radius-lg);
        box-shadow: var(--smarthr-shadow-lg);
        padding: 40px 30px;
        text-align: center;
        position: relative;
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    .glass-preview-card:hover {
        border-color: rgba(79, 70, 229, 0.25);
        box-shadow: var(--smarthr-shadow-hover);
    }

    /* Card Badge Dimensions */
    .card-3d-badge-container {
        width: 340px;
        height: 215px; /* CR-80 card standard proportional aspect */
        margin: 0 auto 30px auto;
        position: relative;
    }

    .badge-3d {
        width: 100%;
        height: 100%;
        position: relative;
        transform-style: preserve-3d;
        transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }

    .badge-3d.flipped {
        transform: rotateY(180deg);
    }

    .card-side-face {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.14);
        transition: all 0.3s ease;
    }

    .card-3d-badge-container:hover .card-side-face {
        box-shadow: 0 16px 36px rgba(79, 70, 229, 0.22);
    }

    /* Front Design */
    .card-face-front {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 18px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .card-face-front::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.16) 1px, transparent 0);
        background-size: 8px 8px;
        opacity: 0.45;
        pointer-events: none;
    }

    .corp-header-brand {
        font-family: 'Outfit', sans-serif;
        font-size: 9pt;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        border-bottom: 1px solid rgba(255, 255, 255, 0.25);
        padding-bottom: 6px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 2;
    }

    .emp-row-info {
        display: flex;
        align-items: center;
        gap: 14px;
        text-align: left;
        margin-top: 8px;
        z-index: 2;
    }

    .emp-badge-photo {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        border: 2.5px solid rgba(255, 255, 255, 0.6);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
        object-fit: cover;
    }

    .avatar-circle-fallback {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 22px;
        color: #ffffff;
        text-transform: uppercase;
        border: 2.5px solid rgba(255, 255, 255, 0.6);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
    }

    .emp-badge-details {
        min-width: 0;
    }

    .emp-badge-name {
        font-family: 'Outfit', sans-serif;
        font-size: 12pt;
        font-weight: 700;
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .emp-badge-title {
        font-size: 8pt;
        font-weight: 500;
        opacity: 0.9;
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .emp-badge-dept {
        font-size: 7.5pt;
        opacity: 0.75;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .emp-badge-code {
        font-family: 'Outfit', sans-serif;
        font-size: 9pt;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.12);
        padding: 6px 10px;
        border-radius: 6px;
        text-align: center;
        letter-spacing: 1.5px;
        z-index: 2;
    }

    /* Back Design */
    .card-face-back {
        background: #ffffff;
        color: #1e293b;
        transform: rotateY(180deg);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 18px;
        border: 1px solid var(--smarthr-border);
    }

    .back-qr-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 8px;
    }

    .back-qr-img {
        width: 62px;
        height: 62px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 2px;
        background: #ffffff;
    }

    .back-brand-box {
        text-align: right;
    }

    .back-brand-text {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 13pt;
        color: var(--smarthr-primary);
        letter-spacing: -0.5px;
        line-height: 1;
    }

    .back-brand-tag {
        font-size: 5.5pt;
        color: var(--smarthr-text-muted);
        font-weight: 600;
        text-transform: uppercase;
        margin-top: 3px;
    }

    .back-details-stack {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin: 6px 0;
        text-align: left;
    }

    .back-detail-item {
        display: flex;
        justify-content: space-between;
        font-size: 7.5pt;
        border-bottom: 1px dashed #f1f5f9;
        padding-bottom: 2px;
    }

    .back-label {
        color: #64748b;
        font-weight: 500;
    }

    .back-val {
        font-weight: 600;
        color: #0f172a;
    }

    .back-disclaimer {
        font-size: 5.5pt;
        color: #94a3b8;
        line-height: 1.35;
        text-align: center;
        border-top: 1px solid #f1f5f9;
        padding-top: 8px;
    }

    .pulse-glow-indicator {
        font-size: 13px;
        color: var(--smarthr-primary);
        margin-bottom: 15px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
    }

    .pulse-animation {
        animation: pulseEffect 2.2s infinite;
    }

    @keyframes pulseEffect {
        0% { opacity: 0.6; }
        50% { opacity: 1; }
        100% { opacity: 0.6; }
    }
</style>
@endpush

@section('content')
<div class="fade-in">
    {{-- Page Header --}}
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 display-font mb-1">{{ $employee->full_name }} — ID Card</h1>
            <div class="breadcrumb-custom">
                <i class="bi bi-house-door"></i>
                <span>/</span>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <a href="{{ route('employees.id-cards.index') }}">ID Cards</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <span class="text-muted">{{ $employee->employee_code }}</span>
            </div>
        </div>
        <div>
            <a href="{{ route('employees.id-cards.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-2 fw-semibold" style="border-radius: var(--smarthr-radius-md); padding: 10px 16px;">
                <i class="bi bi-arrow-left"></i> Back to Directory
            </a>
        </div>
    </div>

    {{-- Main Centered Badge Display --}}
    <div class="card-preview-wrapper">
        <div class="glass-preview-card">
            
            <div class="pulse-glow-indicator pulse-animation">
                <i class="bi bi-arrow-left-right"></i> Click or Hover Badge to Rotate
            </div>

            {{-- 3D Rotating ID Card Badge --}}
            <div class="card-3d-badge-container" onclick="rotateBadge()">
                <div class="badge-3d" id="physical-badge-3d">
                    
                    {{-- Front Side --}}
                    <div class="card-side-face card-face-front">
                        <div class="corp-header-brand">
                            <span>SmartHR · Badge</span>
                            <span class="badge bg-white text-dark py-0.5 px-1.5 font-monospace" style="font-size: 5pt; border-radius:3px;">STAFF</span>
                        </div>

                        <div class="emp-row-info">
                            @if($employee->profile_photo_url)
                                <img src="{{ $employee->profile_photo_url }}" alt="{{ $employee->full_name }}" class="emp-badge-photo">
                            @else
                                @php
                                    $initials = strtoupper(substr($employee->first_name, 0, 1) . substr($employee->last_name, 0, 1));
                                    $colorIndex = crc32($employee->employee_code) % 7;
                                @endphp
                                <div class="avatar-circle-fallback avatar-color-{{ $colorIndex }}">
                                    {{ $initials }}
                                </div>
                            @endif
                            
                            <div class="emp-badge-details">
                                <div class="emp-badge-name">{{ $employee->full_name }}</div>
                                <div class="emp-badge-title">{{ $employee->designation->name ?? 'Staff Member' }}</div>
                                <div class="emp-badge-dept">{{ $employee->department->name ?? '—' }}</div>
                            </div>
                        </div>

                        <div class="emp-badge-code">
                            {{ $employee->employee_code }}
                        </div>
                    </div>

                    {{-- Back Side --}}
                    <div class="card-side-face card-face-back">
                        <div class="back-qr-row">
                            @if($qrCodeUrl)
                                <img src="{{ $qrCodeUrl }}" alt="QR Code" class="back-qr-img">
                            @else
                                <div class="alert alert-warning py-1 px-2 mb-0 text-center d-flex align-items-center justify-content-center" style="font-size:5.5pt; width: 62px; height:62px; border-radius:6px; line-height:1.2;">
                                    No QR
                                </div>
                            @endif
                            
                            <div class="back-brand-box">
                                <div class="back-brand-text">Smart<span style="color:#0f172a;">HR</span></div>
                                <div class="back-brand-tag">Troe System</div>
                            </div>
                        </div>

                        <div class="back-details-stack">
                            <div class="back-detail-item">
                                <span class="back-label">Joining Date</span>
                                <span class="back-val">{{ $employee->joining_date?->format('d M Y') ?? '—' }}</span>
                            </div>
                            <div class="back-detail-item">
                                <span class="back-label">Blood Group</span>
                                <span class="back-val">{{ $employee->blood_group ?? '—' }}</span>
                            </div>
                            <div class="back-detail-item">
                                <span class="back-label">Work Email</span>
                                <span class="back-val">{{ $employee->email }}</span>
                            </div>
                            <div class="back-detail-item">
                                <span class="back-label">Emergency Contact</span>
                                <span class="back-val">{{ $employee->emergencyContacts->first()->phone ?? '—' }}</span>
                            </div>
                        </div>

                        <div class="back-disclaimer">
                            Property of Troe System. If found, please return to the Corporate HR Department. Scan QR to verify.
                        </div>
                    </div>

                </div>
            </div>

            {{-- Controls Panel --}}
            <div class="d-flex flex-column gap-3 mt-4">
                <button class="btn btn-smarthr-outline w-100 d-flex align-items-center justify-content-center gap-2 py-2.5" onclick="rotateBadge()">
                    <i class="bi bi-arrow-left-right"></i> Flip Card (Rotate 3D)
                </button>
                
                <div class="row g-2">
                    <div class="col-6">
                        <form action="{{ route('employees.id-cards.download', $employee->uuid) }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-smarthr w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 font-weight-bold">
                                <i class="bi bi-download"></i> Download PDF
                            </button>
                        </form>
                    </div>
                    <div class="col-6">
                        <button class="btn btn-sm btn-outline-secondary w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 font-weight-bold" onclick="printBadge()">
                            <i class="bi bi-printer"></i> Print Badge
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let isFlipped = false;

    // Toggle 3D rotation flip
    function rotateBadge() {
        const badge = document.getElementById('physical-badge-3d');
        if (badge) {
            isFlipped = !isFlipped;
            if (isFlipped) {
                badge.classList.add('flipped');
            } else {
                badge.classList.remove('flipped');
            }
        }
    }

    // Trigger instant printer dialogue
    function printBadge() {
        window.print();
    }
</script>
@endpush

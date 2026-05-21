@extends('layouts.app')

@section('title', $employee->full_name . ' Profile Dossier')

@push('styles')
<style>
    /* Premium Dossier Styling */
    .dossier-card {
        background: var(--smarthr-card-bg);
        border: 1px solid var(--smarthr-border);
        border-radius: var(--smarthr-radius-lg);
        box-shadow: var(--smarthr-shadow-md);
        transition: var(--smarthr-transition);
        overflow: hidden;
    }

    .dossier-card:hover {
        box-shadow: var(--smarthr-shadow-lg);
    }

    /* Tab Layout & Micro-interactions */
    .profile-tabs .nav-link {
        border: none;
        color: var(--smarthr-text-muted);
        font-weight: 600;
        padding: 14px 20px;
        font-size: 13.5px;
        border-bottom: 2px solid transparent;
        transition: var(--smarthr-transition);
    }

    .profile-tabs .nav-link:hover {
        color: var(--smarthr-primary);
        background: #f8fafc;
    }

    .profile-tabs .nav-link.active {
        color: var(--smarthr-primary);
        border-bottom-color: var(--smarthr-primary);
        font-weight: 700;
        background: transparent;
    }

    /* Timeline Bullet Layout */
    .timeline-connect {
        position: relative;
        padding-left: 36px;
    }

    .timeline-connect::before {
        content: '';
        position: absolute;
        left: 17px;
        top: 8px;
        bottom: 8px;
        width: 2px;
        background-color: var(--smarthr-border);
        z-index: 1;
    }

    .timeline-dot {
        position: absolute;
        left: 4px;
        top: 4px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #ffffff;
        border: 2px solid var(--smarthr-border);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
        transition: var(--smarthr-transition);
    }

    .timeline-item:hover .timeline-dot {
        border-color: var(--smarthr-primary);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }

    /* Left Dossier Sidebar Sticky Offset */
    .sticky-dossier-sidebar {
        position: sticky;
        top: 90px;
        z-index: 10;
    }
</style>
@endpush

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h1 class="h2 display-font mb-1">{{ $employee->full_name }} Profile</h1>
            <div class="breadcrumb-custom">
                <i class="bi bi-house-door"></i>
                <span>/</span>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <a href="{{ route('employees.index') }}">Employees</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <span class="text-muted">{{ $employee->employee_code }}</span>
            </div>
        </div>
        <div class="d-flex gap-2 w-100 w-sm-auto flex-wrap">
            <a href="{{ route('employees.edit', $employee->uuid) }}" class="btn btn-smarthr-outline flex-grow-1 flex-sm-grow-0 shadow-sm">
                <i class="bi bi-pencil-square"></i> Edit Profile
            </a>
            @can('manage-employees')
            <button class="btn btn-warning flex-grow-1 flex-sm-grow-0 shadow-sm" data-bs-toggle="modal" data-bs-target="#resetPasswordModal"
                    style="font-size: 13px; font-weight: 600; color: #92400e;">
                <i class="bi bi-key-fill"></i> Reset Password
            </button>
            @endcan
            <a href="{{ route('employees.index') }}" class="btn btn-secondary flex-grow-1 flex-sm-grow-0 shadow-sm">
                <i class="bi bi-arrow-left"></i> Directory
            </a>
        </div>
    </div>

    <!-- Main Dossier 2-Column Grid -->
    <div class="row g-4">
        <!-- 1. Left Summary Column -->
        <div class="col-xl-4">
            <div class="sticky-dossier-sidebar">
                <!-- Profile Overview Card -->
                <div class="dossier-card text-center p-4 mb-4">
                    <div class="position-relative d-inline-block mx-auto mb-3">
                        <img src="{{ $employee->profile_photo_url }}" alt="{{ $employee->full_name }}" class="rounded-circle border border-4 border-white shadow" width="110" height="110" style="object-fit: cover;">
                        <span class="position-absolute bottom-0 end-0 p-1 bg-{{ $employee->employment_status->color() }} border border-3 border-white rounded-circle" style="width: 18px; height: 18px;" title="{{ $employee->employment_status->label() }}"></span>
                    </div>
                    <h4 class="fw-bold mb-1 display-font text-dark" style="font-size: 19px;">{{ $employee->full_name }}</h4>
                    <p class="text-indigo fw-semibold mb-2" style="font-size: 13.5px;">
                        {{ $employee->designation?->name ?? 'No Designation' }}
                    </p>
                    <span class="badge badge-{{ $employee->employment_status->color() }}-subtle uppercase mb-4" style="font-size: 10.5px; padding: 6px 12px; font-weight: 700;">
                        {{ $employee->employment_status->label() }}
                    </span>

                    <div class="border-top pt-3 text-start">
                        <div class="row g-3" style="font-size: 13.5px;">
                            <div class="col-6">
                                <span class="text-muted d-block" style="font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">Code ID</span>
                                <span class="fw-bold font-monospace text-dark">{{ $employee->employee_code }}</span>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block" style="font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">Department</span>
                                <strong class="text-dark">{{ $employee->department?->name ?? 'N/A' }}</strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block" style="font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">Date Joined</span>
                                <strong class="text-dark">{{ $employee->joining_date->format('d M Y') }}</strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block" style="font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">Contract Type</span>
                                <span class="badge bg-light text-dark border fw-semibold" style="font-size: 11px;">{{ $employee->employment_type->label() }}</span>
                            </div>
                            <div class="col-12 border-top pt-3 mt-3">
                                <span class="text-muted d-block mb-2" style="font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Contact Dossier</span>
                                <div class="d-flex align-items-center gap-2 mb-1.5">
                                    <i class="bi bi-envelope text-indigo" style="font-size: 14px;"></i>
                                    <a href="mailto:{{ $employee->email }}" class="text-dark fw-medium text-decoration-none hover-indigo" style="word-break: break-all;">{{ $employee->email }}</a>
                                </div>
                                @if($employee->phone)
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-telephone text-indigo" style="font-size: 14px;"></i>
                                        <a href="tel:{{ $employee->phone }}" class="text-dark fw-medium text-decoration-none hover-indigo">{{ $employee->phone }}</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reporting Manager Card -->
                @if($employee->reportingManager)
                    <div class="dossier-card p-3 mb-4">
                        <h6 class="fw-bold mb-3 border-bottom pb-2" style="font-size: 13px; color: var(--smarthr-dark); text-transform: uppercase; letter-spacing: 0.5px;">Reporting Manager</h6>
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ $employee->reportingManager->profile_photo_url }}" alt="{{ $employee->reportingManager->full_name }}" class="rounded-circle border" width="44" height="44" style="object-fit: cover;">
                            <div>
                                <div class="fw-bold text-dark" style="font-size: 13px;">{{ $employee->reportingManager->full_name }}</div>
                                <div class="text-muted" style="font-size: 11.5px;">{{ $employee->reportingManager->designation?->name ?? 'Manager' }}</div>
                                <span class="badge bg-primary-subtle text-indigo font-monospace fw-bold mt-1" style="font-size: 9.5px;">{{ $employee->reportingManager->employee_code }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- QR Badge Card -->
                @if($employee->qr_code_path)
                    <div class="dossier-card p-3 text-center">
                        <h6 class="fw-bold mb-3 border-bottom pb-2 text-start" style="font-size: 13px; color: var(--smarthr-dark); text-transform: uppercase; letter-spacing: 0.5px;">Dossier Badge QR</h6>
                        <div class="bg-light rounded-4 p-3 d-inline-block border border-dashed border-2 mb-2">
                            <img src="{{ asset('storage/' . $employee->qr_code_path) }}" alt="QR Badge" style="max-width: 140px; height: 140px;">
                        </div>
                        <div class="text-muted mb-3" style="font-size: 11px; line-height: 1.35;">Clock in / out dynamically by displaying badge QR code to terminals.</div>
                        <a href="{{ asset('storage/' . $employee->qr_code_path) }}" download="badge_{{ $employee->employee_code }}.png" class="btn btn-sm btn-light border w-100 shadow-sm" style="font-size: 12px; font-weight: 600;">
                            <i class="bi bi-download me-1"></i> Download QR Code
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- 2. Right Dossier Tabbed Details Column -->
        <div class="col-xl-8">
            <div class="dossier-card h-100" style="min-height: 600px;">
                <!-- Tabs Navigation -->
                <ul class="nav nav-tabs profile-tabs border-bottom" id="dossierTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab" aria-controls="personal" aria-selected="true">
                            <i class="bi bi-person-lines-fill me-1.5"></i> Personal
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="bank-tab" data-bs-toggle="tab" data-bs-target="#bank" type="button" role="tab" aria-controls="bank" aria-selected="false">
                            <i class="bi bi-bank me-1.5"></i> Bank Payouts
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="education-tab" data-bs-toggle="tab" data-bs-target="#education" type="button" role="tab" aria-controls="education" aria-selected="false">
                            <i class="bi bi-mortarboard me-1.5"></i> Education
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="experience-tab" data-bs-toggle="tab" data-bs-target="#experience" type="button" role="tab" aria-controls="experience" aria-selected="false">
                            <i class="bi bi-briefcase me-1.5"></i> Experience
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="emergency-tab" data-bs-toggle="tab" data-bs-target="#emergency" type="button" role="tab" aria-controls="emergency" aria-selected="false">
                            <i class="bi bi-heart-pulse me-1.5"></i> Emergency
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="timeline-tab" data-bs-toggle="tab" data-bs-target="#timeline" type="button" role="tab" aria-controls="timeline" aria-selected="false">
                            <i class="bi bi-clock-history me-1.5"></i> Timeline
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button" role="tab" aria-controls="documents" aria-selected="false">
                            <i class="bi bi-folder2-open me-1.5"></i> Documents
                            @if($employee->documents->count() > 0)
                                <span class="badge bg-indigo text-white ms-1" style="font-size: 9px; border-radius: 20px;">{{ $employee->documents->count() }}</span>
                            @endif
                        </button>
                    </li>
                </ul>

                <!-- Tabs Content Workspace -->
                <div class="tab-content p-4" id="dossierTabsContent">
                    
                    <!-- 2.1 Personal Workspace -->
                    <div class="tab-pane fade show active" id="personal" role="tabpanel" aria-labelledby="personal-tab">
                        <div class="row g-3" style="font-size: 14px;">
                            <div class="col-sm-6 mb-2 border-bottom border-light pb-2">
                                <span class="text-muted d-block mb-1" style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Date of Birth</span>
                                <span class="text-dark fw-bold">{{ $employee->date_of_birth?->format('d M Y') ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-6 mb-2 border-bottom border-light pb-2">
                                <span class="text-muted d-block mb-1" style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Gender</span>
                                <span class="text-dark fw-bold">{{ $employee->gender?->label() ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-6 mb-2 border-bottom border-light pb-2">
                                <span class="text-muted d-block mb-1" style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Marital Status</span>
                                <span class="text-dark fw-bold">{{ ucfirst($employee->marital_status ?? 'N/A') }}</span>
                            </div>
                            <div class="col-sm-6 mb-2 border-bottom border-light pb-2">
                                <span class="text-muted d-block mb-1" style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Blood Group</span>
                                <span class="badge bg-danger-subtle text-danger font-monospace fw-bold" style="padding: 5px 9px; font-size: 11px;">
                                    {{ $employee->blood_group ?? 'N/A' }}
                                </span>
                            </div>
                            <div class="col-sm-6 mb-2 border-bottom border-light pb-2">
                                <span class="text-muted d-block mb-1" style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Nationality</span>
                                <span class="text-dark fw-bold">{{ $employee->nationality ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-6 mb-2 border-bottom border-light pb-2">
                                <span class="text-muted d-block mb-1" style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">National ID Card (Aadhaar)</span>
                                <span class="text-dark fw-bold font-monospace">{{ $employee->national_id ?? 'N/A' }}</span>
                            </div>
                            
                            <!-- Address Card -->
                            <div class="col-12 mt-4">
                                <div class="card bg-light border-0 rounded-4 p-3 shadow-sm">
                                    <div class="row">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <h6 class="fw-bold mb-2 text-indigo" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;"><i class="bi bi-geo-alt me-1"></i>Current Residence</h6>
                                            <p class="mb-0 text-dark" style="font-size: 13.5px; line-height: 1.45;">{{ $employee->current_address ?? 'Residential address not logged.' }}</p>
                                        </div>
                                        <div class="col-md-6 border-start border-light ps-md-4">
                                            <h6 class="fw-bold mb-2 text-indigo" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;"><i class="bi bi-geo-alt-fill me-1"></i>Permanent Domicile</h6>
                                            <p class="mb-0 text-dark" style="font-size: 13.5px; line-height: 1.45;">{{ $employee->permanent_address ?? 'Same as current address.' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2.2 Bank Payouts Workspace -->
                    <div class="tab-pane fade" id="bank" role="tabpanel" aria-labelledby="bank-tab">
                        @forelse($employee->bankDetails as $bank)
                            <div class="card border border-light rounded-4 p-3 mb-3 shadow-sm">
                                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="stat-icon success" style="width: 32px; height: 32px; font-size: 14px; border-radius: 8px; flex-shrink: 0;">
                                            <i class="bi bi-credit-card-fill"></i>
                                        </div>
                                        <div class="fw-bold text-dark" style="font-size: 14.5px;">{{ $bank->bank_name }}</div>
                                    </div>
                                    @if($bank->is_primary)
                                        <span class="badge badge-success-subtle font-monospace" style="font-size: 9.5px; padding: 5px 9px;">
                                            PRIMARY PAYOUT
                                        </span>
                                    @endif
                                </div>
                                <div class="row g-3" style="font-size: 13.5px;">
                                    <div class="col-md-4">
                                        <span class="text-muted d-block mb-1" style="font-size: 11px;">Account Number</span>
                                        <strong class="text-dark font-monospace">{{ $bank->account_number }}</strong>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="text-muted d-block mb-1" style="font-size: 11px;">IFSC Code</span>
                                        <strong class="text-dark font-monospace text-uppercase text-indigo">{{ $bank->ifsc_code }}</strong>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="text-muted d-block mb-1" style="font-size: 11px;">Branch Location</span>
                                        <strong class="text-dark">{{ $bank->branch_name ?? 'N/A' }}</strong>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <div class="empty-state-icon bg-light text-muted"><i class="bi bi-bank"></i></div>
                                <h5>No Payout Accounts</h5>
                                <p>This employee dossier does not have registered active bank detail accounts. Salary checks will require manual runs.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- 2.3 Education Workspace -->
                    <div class="tab-pane fade" id="education" role="tabpanel" aria-labelledby="education-tab">
                        @forelse($employee->education as $edu)
                            <div class="card border border-light rounded-4 p-3 mb-3 shadow-sm">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="stat-icon primary bg-light text-indigo" style="width: 40px; height: 40px; font-size: 16px; border-radius: 8px; flex-shrink: 0;">
                                        <i class="bi bi-mortarboard-fill"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-2">
                                            <h6 class="fw-bold mb-0 text-dark" style="font-size: 14.5px;">{{ $edu->degree }}</h6>
                                            <span class="badge bg-light text-dark border font-monospace" style="font-size: 11px;">
                                                {{ $edu->start_date->format('Y') }} - {{ $edu->end_date?->format('Y') ?? 'Present' }}
                                            </span>
                                        </div>
                                        <div class="fw-semibold text-indigo mb-1" style="font-size: 13px;">{{ $edu->institution }}</div>
                                        @if($edu->field_of_study)
                                            <div class="text-muted" style="font-size: 12.5px;">Field: {{ $edu->field_of_study }}</div>
                                        @endif
                                        @if($edu->grade)
                                            <div class="mt-2">
                                                <span class="badge bg-light border text-dark font-monospace" style="font-size: 11px;">Grade: {{ $edu->grade }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <div class="empty-state-icon bg-light text-muted"><i class="bi bi-mortarboard"></i></div>
                                <h5>No Academic Records</h5>
                                <p>No academic degrees or educational dossiers registered for this employee.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- 2.4 Work Experience Workspace -->
                    <div class="tab-pane fade" id="experience" role="tabpanel" aria-labelledby="experience-tab">
                        @forelse($employee->experiences as $exp)
                            <div class="card border border-light rounded-4 p-3 mb-3 shadow-sm">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="stat-icon info bg-light text-secondary" style="width: 40px; height: 40px; font-size: 16px; border-radius: 8px; flex-shrink: 0;">
                                        <i class="bi bi-briefcase-fill"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-2">
                                            <h6 class="fw-bold mb-0 text-dark" style="font-size: 14.5px;">{{ $exp->designation }}</h6>
                                            <span class="badge bg-light text-dark border font-monospace" style="font-size: 11px;">
                                                {{ $exp->start_date->format('M Y') }} - {{ $exp->end_date?->format('M Y') ?? 'Present' }}
                                            </span>
                                        </div>
                                        <div class="fw-semibold text-indigo mb-2" style="font-size: 13px;">{{ $exp->company_name }}</div>
                                        @if($exp->description)
                                            <p class="mb-0 text-muted" style="font-size: 12.5px; line-height: 1.45;">{{ $exp->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <div class="empty-state-icon bg-light text-muted"><i class="bi bi-briefcase"></i></div>
                                <h5>No Corporate Background</h5>
                                <p>This employee appears to have been registered as a fresher or has no previous employer experience logged.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- 2.5 Emergency Contacts Workspace -->
                    <div class="tab-pane fade" id="emergency" role="tabpanel" aria-labelledby="emergency-tab">
                        @forelse($employee->emergencyContacts as $ec)
                            <div class="card border border-light rounded-4 p-3 mb-3 shadow-sm">
                                <div class="d-flex justify-content-between align-items-start mb-2 border-bottom pb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="stat-icon danger bg-light text-danger" style="width: 32px; height: 32px; font-size: 14px; border-radius: 8px; flex-shrink: 0;">
                                            <i class="bi bi-shield-fill-exclamation"></i>
                                        </div>
                                        <div class="fw-bold text-dark" style="font-size: 14px;">{{ $ec->name }}</div>
                                    </div>
                                    <span class="badge badge-danger-subtle text-uppercase" style="font-size: 9.5px; padding: 4px 8px;">
                                        {{ $ec->relationship }}
                                    </span>
                                </div>
                                <div class="row g-3 text-start" style="font-size: 13.5px;">
                                    <div class="col-sm-6">
                                        <span class="text-muted d-block" style="font-size: 11px;">Primary Call Line</span>
                                        <a href="tel:{{ $ec->phone }}" class="text-dark fw-bold text-decoration-none hover-indigo"><i class="bi bi-telephone text-indigo me-1"></i> {{ $ec->phone }}</a>
                                    </div>
                                    @if($ec->email)
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block" style="font-size: 11px;">Email Address</span>
                                            <a href="mailto:{{ $ec->email }}" class="text-dark fw-bold text-decoration-none hover-indigo"><i class="bi bi-envelope text-indigo me-1"></i> {{ $ec->email }}</a>
                                        </div>
                                    @endif
                                    @if($ec->address)
                                        <div class="col-12 mt-2 pt-2 border-top border-light">
                                            <span class="text-muted d-block" style="font-size: 11px; margin-bottom: 2px;">Residential Location</span>
                                            <span class="text-muted" style="font-size: 13px;">{{ $ec->address }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <div class="empty-state-icon bg-light text-muted text-danger"><i class="bi bi-shield-exclamation text-danger"></i></div>
                                <h5 class="text-danger">No Emergency Contacts Registered</h5>
                                <p class="text-muted">High Risk: No emergency relations logged on this profile yet.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- 2.6 Operations Timeline Workspace -->
                    <div class="tab-pane fade" id="timeline" role="tabpanel" aria-labelledby="timeline-tab">
                        <div class="timeline-connect">
                            @forelse($employee->timeline as $event)
                                @php
                                    $color = $event->color ?? 'primary';
                                    $icon = $event->icon ?? 'bi-info-circle';
                                @endphp
                                <div class="timeline-item position-relative mb-4">
                                    <!-- Bullet Point -->
                                    <div class="timeline-dot text-{{ $color }} shadow-sm">
                                        <i class="bi {{ $icon }}" style="font-size: 13px;"></i>
                                    </div>
                                    
                                    <!-- Card Content -->
                                    <div class="card border border-light rounded-4 p-3 shadow-sm bg-white" style="margin-left: 10px;">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                            <h6 class="fw-bold mb-0 text-dark" style="font-size: 14px;">{{ $event->title }}</h6>
                                            <span class="badge bg-light text-dark border font-monospace" style="font-size: 11px;">
                                                {{ $event->effective_date->format('d M Y') }}
                                            </span>
                                        </div>
                                        @if($event->description)
                                            <p class="text-muted mb-2" style="font-size: 13px; line-height: 1.45;">{{ $event->description }}</p>
                                        @endif
                                        @if($event->from_value && $event->to_value)
                                            <div class="d-inline-flex align-items-center gap-2 rounded-3 bg-light px-3 py-1.5 border border-light" style="font-size: 12px; font-weight: 500;">
                                                <span class="text-muted">{{ $event->from_value }}</span>
                                                <i class="bi bi-arrow-right text-indigo"></i>
                                                <span class="text-indigo fw-bold">{{ $event->to_value }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="empty-state">
                                    <div class="empty-state-icon bg-light text-muted"><i class="bi bi-clock-history"></i></div>
                                    <h5>No Timeline Milestones</h5>
                                    <p>No corporate relocations, designations adjustments, promotions, or pay-rate revisions have been seeded for this profile.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- 2.7 Documents Vault Workspace -->
                    <div class="tab-pane fade" id="documents" role="tabpanel" aria-labelledby="documents-tab">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h6 class="fw-bold mb-0 display-font" style="font-size: 15px; color: var(--smarthr-dark);">Document Vault</h6>
                                <div class="text-muted" style="font-size: 12px;">{{ $employee->documents->count() }} document(s) on record</div>
                            </div>
                            <a href="{{ route('employees.documents.index', $employee->uuid) }}" class="btn btn-smarthr btn-sm shadow-sm">
                                <i class="bi bi-folder2-open me-1"></i> Open Full Vault
                            </a>
                        </div>
                        @if($employee->documents->isEmpty())
                            <div class="empty-state" style="padding: 36px 0;">
                                <div class="empty-state-icon bg-light text-muted"><i class="bi bi-folder2-open"></i></div>
                                <h5>No Documents Uploaded</h5>
                                <p>Upload important HR documents like Aadhaar, PAN, offer letters, and contracts.</p>
                                @can('upload-documents')
                                <a href="{{ route('employees.documents.index', $employee->uuid) }}" class="btn btn-smarthr btn-sm">
                                    <i class="bi bi-cloud-arrow-up-fill"></i> Upload Document
                                </a>
                                @endcan
                            </div>
                        @else
                            <div class="row g-2">
                                @foreach($employee->documents->take(6) as $doc)
                                    @php
                                        $ext = strtolower(pathinfo($doc->file_name, PATHINFO_EXTENSION));
                                        $iconBg = match(true) {
                                            $ext === 'pdf'                      => ['bg' => '#fee2e2', 'color' => '#dc2626', 'icon' => 'bi-file-earmark-pdf-fill'],
                                            in_array($ext, ['jpg','jpeg','png'])=> ['bg' => '#dbeafe', 'color' => '#2563eb', 'icon' => 'bi-file-earmark-image-fill'],
                                            in_array($ext, ['doc','docx'])      => ['bg' => '#ede9fe', 'color' => '#7c3aed', 'icon' => 'bi-file-earmark-word-fill'],
                                            default                             => ['bg' => '#f1f5f9', 'color' => '#64748b', 'icon' => 'bi-file-earmark-fill'],
                                        };
                                    @endphp
                                    <div class="col-6">
                                        <div class="border rounded-3 p-2 d-flex align-items-center gap-2" style="font-size: 12px; background: #f8fafc;">
                                            <div style="width:32px;height:32px;border-radius:8px;background:{{ $iconBg['bg'] }};color:{{ $iconBg['color'] }};display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:15px;">
                                                <i class="bi {{ $iconBg['icon'] }}"></i>
                                            </div>
                                            <div class="flex-grow-1 min-w-0">
                                                <div class="fw-semibold text-dark text-truncate" style="font-size: 12px;">{{ $doc->title }}</div>
                                                <div class="text-muted" style="font-size: 10.5px;">{{ $doc->category?->name ?? 'Document' }}</div>
                                            </div>
                                            @if($doc->is_verified)
                                                <i class="bi bi-shield-check text-success" title="Verified" style="font-size: 13px; flex-shrink: 0;"></i>
                                            @else
                                                <i class="bi bi-clock text-warning" title="Pending Verification" style="font-size: 13px; flex-shrink: 0;"></i>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if($employee->documents->count() > 6)
                                <div class="text-center mt-3">
                                    <a href="{{ route('employees.documents.index', $employee->uuid) }}" class="btn btn-sm btn-light border shadow-sm" style="font-size: 12px; font-weight: 600;">
                                        <i class="bi bi-arrow-right me-1"></i> View all {{ $employee->documents->count() }} documents
                                    </a>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@can('manage-employees')
{{-- Admin Reset Password Modal --}}
<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
        <div class="modal-content shadow-lg border-0" style="border-radius: 16px; overflow: hidden;">
            <div style="background: linear-gradient(135deg, #f59e0b, #d97706); padding: 20px 24px;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-size:20px;color:white;">
                        <i class="bi bi-key-fill"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-white mb-0">Reset Employee Password</h5>
                        <div style="font-size: 12.5px; color: rgba(255,255,255,0.8);">{{ $employee->full_name }} &bull; {{ $employee->employee_code }}</div>
                    </div>
                </div>
            </div>
            <form id="resetPasswordForm" action="{{ route('employees.reset-password', $employee->uuid) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-warning d-flex gap-2 align-items-start rounded-3" style="font-size: 12.5px;">
                        <i class="bi bi-exclamation-triangle-fill mt-1" style="flex-shrink:0;"></i>
                        <span>You are setting a new password for <strong>{{ $employee->full_name }}</strong>. Please share the new password with them securely.</span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">New Password <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <input type="password" name="password" id="adminNewPassword" class="form-control pe-5"
                                   placeholder="Minimum 8 characters" required minlength="8">
                            <button type="button" class="toggle-password-btn"
                                    style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;font-size:16px;"
                                    onclick="var f=document.getElementById('adminNewPassword');f.type=f.type==='password'?'text':'password';this.querySelector('i').className='bi bi-'+(f.type==='password'?'eye':'eye-slash');">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-1">
                        <label class="form-label fw-semibold">Confirm New Password <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <input type="password" name="password_confirmation" id="adminConfirmPassword" class="form-control pe-5"
                                   placeholder="Re-enter password" required minlength="8">
                            <button type="button" class="toggle-password-btn"
                                    style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;font-size:16px;"
                                    onclick="var f=document.getElementById('adminConfirmPassword');f.type=f.type==='password'?'text':'password';this.querySelector('i').className='bi bi-'+(f.type==='password'?'eye':'eye-slash');">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <small id="adminMatchMsg" class="d-none mt-1" style="font-size: 11.5px;"></small>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning fw-bold" id="adminResetBtn" style="color: #92400e;">
                        <i class="bi bi-key-fill me-1"></i> Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan
@endsection

@push('scripts')
<script>
// Admin reset password — match check
document.getElementById('adminConfirmPassword')?.addEventListener('input', function () {
    const np  = document.getElementById('adminNewPassword').value;
    const cp  = this.value;
    const msg = document.getElementById('adminMatchMsg');
    if (!cp) { msg.classList.add('d-none'); return; }
    msg.classList.remove('d-none');
    msg.innerHTML = np === cp
        ? '<i class="bi bi-check-circle-fill text-success me-1"></i><span class="text-success">Passwords match</span>'
        : '<i class="bi bi-x-circle-fill text-danger me-1"></i><span class="text-danger">Passwords do not match</span>';
});

// Admin reset password — AJAX submit
$('#resetPasswordForm').on('submit', function (e) {
    e.preventDefault();
    const np = document.getElementById('adminNewPassword').value;
    const cp = document.getElementById('adminConfirmPassword').value;
    if (np !== cp) {
        showPremiumToast('Passwords do not match', 'danger');
        return;
    }
    const btn = $('#adminResetBtn');
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Resetting...');

    $.ajax({
        url:  $(this).attr('action'),
        type: 'POST',
        data: $(this).serialize(),
        success: function (res) {
            if (res.success) {
                bootstrap.Modal.getInstance(document.getElementById('resetPasswordModal')).hide();
                showPremiumToast(res.message, 'success');
                document.getElementById('adminNewPassword').value = '';
                document.getElementById('adminConfirmPassword').value = '';
                document.getElementById('adminMatchMsg').classList.add('d-none');
            }
        },
        error: function (xhr) {
            const errors = xhr.responseJSON?.errors;
            if (errors) {
                Object.values(errors).flat().forEach(m => showPremiumToast(m, 'danger'));
            } else {
                showPremiumToast(xhr.responseJSON?.message || 'Password reset failed', 'danger');
            }
        },
        complete: function () {
            btn.prop('disabled', false).html('<i class="bi bi-key-fill me-1"></i> Reset Password');
        }
    });
});
</script>
@endpush

@extends('layouts.app')

@section('title', 'Employee ID Cards Directory — SmartHR')

@push('styles')
<style>
    /* ===== Premium Split-Pane Dashboard Styles ===== */
    .split-pane-container {
        display: flex;
        gap: 24px;
        min-height: 70vh;
        align-items: flex-start;
    }

    .directory-pane {
        flex: 1;
        min-width: 0; /* Prevents flex items from overflowing */
    }

    .preview-pane {
        width: 400px;
        position: sticky;
        top: 24px;
        flex-shrink: 0;
        z-index: 10;
    }

    @media (max-width: 991.98px) {
        .split-pane-container {
            flex-direction: column;
            gap: 24px;
        }
        .preview-pane {
            width: 100%;
            position: relative;
            top: 0;
        }
    }

    /* ===== Live Preview Card Container (Glassmorphic) ===== */
    .glass-preview-container {
        background: var(--smarthr-card-bg);
        border: 1px solid var(--smarthr-border);
        border-radius: var(--smarthr-radius-lg);
        box-shadow: var(--smarthr-shadow-md);
        padding: 24px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .preview-header-glow {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        color: var(--smarthr-primary);
        letter-spacing: -0.5px;
        margin-bottom: 20px;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    /* ===== CSS 3D Flipping Card Badge Mockup ===== */
    .card-3d-wrapper {
        perspective: 1200px;
        width: 320px;
        height: 202px; /* Golden Ratio proportion of 85.6mm x 54mm */
        margin: 0 auto 24px auto;
        position: relative;
    }

    .card-3d {
        width: 100%;
        height: 100%;
        position: relative;
        transform-style: preserve-3d;
        transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }

    .card-3d.flipped {
        transform: rotateY(180deg);
    }

    .card-side {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        transition: all 0.3s ease;
    }

    /* Hover effect to lift the physical card card */
    .card-3d-wrapper:hover .card-side {
        box-shadow: 0 15px 35px rgba(79, 70, 229, 0.2);
    }

    /* ===== Card FRONT styling ===== */
    .card-side-front {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 14px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Micro grid/circuit overlay design */
    .card-side-front::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.15) 1px, transparent 0);
        background-size: 8px 8px;
        opacity: 0.4;
        pointer-events: none;
    }

    .card-corp-header {
        font-family: 'Outfit', sans-serif;
        font-size: 8.5pt;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        border-bottom: 1px solid rgba(255, 255, 255, 0.25);
        padding-bottom: 5px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 2;
    }

    .card-emp-info {
        display: flex;
        align-items: center;
        gap: 12px;
        text-align: left;
        margin-top: 5px;
        z-index: 2;
    }

    .card-emp-photo {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: 2.5px solid rgba(255, 255, 255, 0.6);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        object-fit: cover;
    }

    .card-emp-details {
        min-width: 0;
    }

    .card-emp-name {
        font-family: 'Outfit', sans-serif;
        font-size: 11pt;
        font-weight: 700;
        line-height: 1.2;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .card-emp-title {
        font-size: 7.5pt;
        font-weight: 500;
        opacity: 0.9;
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .card-emp-dept {
        font-size: 7pt;
        opacity: 0.75;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .card-emp-code-bar {
        font-family: 'Outfit', sans-serif;
        font-size: 8.5pt;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.12);
        padding: 5px 8px;
        border-radius: 6px;
        text-align: center;
        letter-spacing: 1.5px;
        z-index: 2;
    }

    /* ===== Card BACK styling ===== */
    .card-side-back {
        background: #ffffff;
        color: #1e293b;
        transform: rotateY(180deg);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 14px;
        border: 1px solid var(--smarthr-border);
    }

    .card-qr-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 6px;
    }

    .card-qr-img {
        width: 58px;
        height: 58px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 2px;
        background: #ffffff;
    }

    .card-qr-logo-placeholder {
        text-align: right;
    }

    .card-qr-logo-text {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 12pt;
        color: var(--smarthr-primary);
        letter-spacing: -0.5px;
        line-height: 1;
    }

    .card-qr-tagline {
        font-size: 5pt;
        color: var(--smarthr-text-muted);
        font-weight: 600;
        text-transform: uppercase;
        margin-top: 2px;
    }

    .card-details-grid {
        display: flex;
        flex-direction: column;
        gap: 3.5px;
        margin: 5px 0;
        text-align: left;
    }

    .card-details-row {
        display: flex;
        justify-content: space-between;
        font-size: 7pt;
        border-bottom: 1px dashed #f1f5f9;
        padding-bottom: 2px;
    }

    .card-details-label {
        color: #64748b;
        font-weight: 500;
    }

    .card-details-val {
        font-weight: 600;
        color: #0f172a;
    }

    .card-property-footer {
        font-size: 5.2pt;
        color: #94a3b8;
        line-height: 1.3;
        text-align: center;
        border-top: 1px solid #f1f5f9;
        padding-top: 6px;
    }

    /* ===== Directory Filters & Table ===== */
    .filter-card {
        background: #ffffff;
        border: 1px solid var(--smarthr-border);
        border-radius: var(--smarthr-radius-lg);
        padding: 16px;
        margin-bottom: 20px;
        box-shadow: var(--smarthr-shadow-sm);
    }

    .directory-table-card {
        background: #ffffff;
        border: 1px solid var(--smarthr-border);
        border-radius: var(--smarthr-radius-lg);
        box-shadow: var(--smarthr-shadow-sm);
        overflow: hidden;
    }

    .employee-row-active {
        background-color: rgba(79, 70, 229, 0.04) !important;
        border-left: 3px solid var(--smarthr-primary) !important;
    }

    .employee-row-checkbox {
        width: 17px;
        height: 17px;
        cursor: pointer;
        border-radius: 4px;
        border-color: #cbd5e1;
    }

    .employee-row-checkbox:checked {
        background-color: var(--smarthr-primary);
        border-color: var(--smarthr-primary);
    }

    /* ===== Floating Bulk Action Bar ===== */
    .floating-bulk-bar {
        position: fixed;
        bottom: 24px;
        left: 50%;
        transform: translateX(-50%) translateY(100px);
        background: rgba(15, 23, 42, 0.95);
        backdrop-filter: blur(10px);
        color: #ffffff;
        padding: 12px 24px;
        border-radius: 100px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        display: flex;
        align-items: center;
        gap: 16px;
        z-index: 1000;
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .floating-bulk-bar.show {
        transform: translateX(-50%) translateY(0);
    }

    /* Custom styles for preview actions */
    .badge-status-pill {
        font-size: 10px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 12px;
        text-transform: uppercase;
    }

    /* Fallback Initials Avatar */
    .avatar-circle-sm {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
        color: #ffffff;
        text-transform: uppercase;
        border: 2px solid #ffffff;
        box-shadow: var(--smarthr-shadow-sm);
        flex-shrink: 0;
    }

    .pulse-glow {
        animation: pulseGlowAnimation 2s infinite;
    }

    @keyframes pulseGlowAnimation {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
</style>
@endpush

@section('content')
<div class="fade-in">
    {{-- Page Header --}}
    <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h1 class="h2 display-font mb-1">Employee ID Cards</h1>
            <div class="breadcrumb-custom">
                <i class="bi bi-house-door"></i>
                <span>/</span>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <span class="text-muted">ID Cards Directory</span>
            </div>
        </div>
    </div>

    {{-- Filter Panel --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('employees.id-cards.index') }}" id="filter-form">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-muted text-uppercase">Search Employee</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 bg-light" 
                               value="{{ request('search') }}" placeholder="Search by name, email or code...">
                    </div>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-muted text-uppercase">Department Filter</label>
                    <select name="department_id" class="form-select bg-light" onchange="this.form.submit()">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <a href="{{ route('employees.id-cards.index') }}" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2" style="border-radius: var(--smarthr-radius-md); font-weight:600; height:38px;">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Main Split-Pane Workspace --}}
    <div class="split-pane-container">
        
        {{-- Left Directory Pane --}}
        <div class="directory-pane">
            <div class="directory-table-card">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="bg-light table-light">
                            <tr>
                                <th class="ps-3" style="width: 40px;">
                                    <input type="checkbox" id="select-all-checkbox" class="employee-row-checkbox form-check-input">
                                </th>
                                <th>Employee</th>
                                <th>Department</th>
                                <th>ID Code</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $employee)
                                @php
                                    $hasQr = $employee->qr_code_path && Storage::disk('public')->exists($employee->qr_code_path);
                                    $qrCodeUrl = $hasQr ? asset('storage/' . $employee->qr_code_path) : '';
                                    $emergency = $employee->emergencyContacts->first();
                                    $emergencyPhone = $emergency ? $emergency->phone : '—';
                                    
                                    // Generate initials and random color class for profile placeholder
                                    $initials = strtoupper(substr($employee->first_name, 0, 1) . substr($employee->last_name, 0, 1));
                                    $colorIndex = crc32($employee->employee_code) % 7;
                                @endphp
                                <tr class="employee-table-row" id="row-{{ $employee->uuid }}" style="cursor: pointer; transition: all 0.2s ease;">
                                    <td class="ps-3" onclick="event.stopPropagation()">
                                        <input type="checkbox" class="employee-row-checkbox employee-select-checkbox form-check-input" value="{{ $employee->uuid }}">
                                    </td>
                                    <td onclick="selectEmployeeForPreview('{{ $employee->uuid }}')">
                                        <div class="d-flex align-items-center gap-3">
                                            @if($employee->profile_photo_url)
                                                <img src="{{ $employee->profile_photo_url }}" alt="{{ $employee->full_name }}" 
                                                     class="rounded-circle border" width="40" height="40" style="object-fit:cover;">
                                            @else
                                                <div class="avatar-circle-sm avatar-color-{{ $colorIndex }}">
                                                    {{ $initials }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold text-dark mb-0">{{ $employee->full_name }}</div>
                                                <div class="text-muted small">{{ $employee->designation->name ?? 'Staff Member' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td onclick="selectEmployeeForPreview('{{ $employee->uuid }}')">
                                        <span class="badge-status-pill bg-light text-dark">{{ $employee->department->name ?? '—' }}</span>
                                    </td>
                                    <td onclick="selectEmployeeForPreview('{{ $employee->uuid }}')">
                                        <strong class="font-monospace text-primary" style="font-size: 13px;">{{ $employee->employee_code }}</strong>
                                    </td>
                                    <td class="text-end pe-3" onclick="event.stopPropagation()">
                                        <div class="d-flex gap-2 justify-content-end">
                                            <button type="button" class="btn btn-sm btn-smarthr-outline d-flex align-items-center gap-1.5" 
                                                    onclick="selectEmployeeForPreview('{{ $employee->uuid }}')">
                                                <i class="bi bi-eye"></i> Preview
                                            </button>
                                            
                                            <a href="{{ route('employees.id-cards.show', $employee->uuid) }}" class="btn btn-sm btn-outline-secondary" title="View Full Page">
                                                <i class="bi bi-box-arrow-up-right"></i>
                                            </a>
                                        </div>
                                        
                                        {{-- Data store for client-side fast bindings --}}
                                        <span id="data-{{ $employee->uuid }}" class="d-none"
                                              data-uuid="{{ $employee->uuid }}"
                                              data-name="{{ $employee->full_name }}"
                                              data-code="{{ $employee->employee_code }}"
                                              data-designation="{{ $employee->designation->name ?? 'Staff Member' }}"
                                              data-department="{{ $employee->department->name ?? '—' }}"
                                              data-photo="{{ $employee->profile_photo_url ?? '' }}"
                                              data-initials="{{ $initials }}"
                                              data-colorclass="avatar-color-{{ $colorIndex }}"
                                              data-qr="{{ $qrCodeUrl }}"
                                              data-joining="{{ $employee->joining_date?->format('d M Y') ?? '—' }}"
                                              data-blood="{{ $employee->blood_group ?? '—' }}"
                                              data-email="{{ $employee->email }}"
                                              data-emergency="{{ $emergencyPhone }}">
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-center py-4">
                                            <div class="d-flex align-items-center justify-content-center text-muted shadow-sm mx-auto mb-3" 
                                                 style="width: 56px; height: 56px; border-radius: 50%; background: #f8fafc; font-size: 24px;">
                                                <i class="bi bi-person-x"></i>
                                            </div>
                                            <h5 class="fw-bold text-dark mb-1">No Employees Found</h5>
                                            <p class="text-muted small">No staff members match the filters or search criteria.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Links --}}
                @if($employees->hasPages())
                    <div class="card-footer bg-white border-top p-3">
                        {{ $employees->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Right Live Preview Pane (Frosted Glassmorphism Wrapper) --}}
        <div class="preview-pane">
            <div class="glass-preview-container">
                <div class="preview-header-glow">
                    <i class="bi bi-phone-vibrate-fill pulse-glow"></i> Interactive Badge Preview
                </div>

                {{-- Double-Sided 3D Flip Card Badge --}}
                <div class="card-3d-wrapper" onclick="toggleCardFlip()">
                    <div class="card-3d" id="preview-badge-3d">
                        
                        {{-- Front Side --}}
                        <div class="card-side card-side-front">
                            <div class="card-corp-header">
                                <span>SmartHR · Badge</span>
                                <span class="badge bg-white text-dark py-0.5 px-1.5 font-monospace" style="font-size: 5pt; border-radius:3px;">STAFF</span>
                            </div>

                            <div class="card-emp-info">
                                <img src="" alt="" class="card-emp-photo d-none" id="card-front-photo">
                                <div class="avatar-circle-sm border border-2 d-none" id="card-front-avatar-initials" style="width:60px; height:60px; font-size:22px;"></div>
                                
                                <div class="card-emp-details">
                                    <div class="card-emp-name" id="card-front-name">—</div>
                                    <div class="card-emp-title" id="card-front-title">—</div>
                                    <div class="card-emp-dept" id="card-front-dept">—</div>
                                </div>
                            </div>

                            <div class="card-emp-code-bar" id="card-front-code">—</div>
                        </div>

                        {{-- Back Side --}}
                        <div class="card-side card-side-back">
                            <div class="card-qr-section">
                                <img src="" alt="QR" class="card-qr-img d-none" id="card-back-qr">
                                <div class="alert alert-warning py-1 px-2 mb-0 d-none text-center" id="card-back-no-qr" style="font-size:5.5pt; width: 62px; height:62px; border-radius:6px; display:flex; align-items:center; justify-content:center; line-height:1.2;">
                                    No QR
                                </div>
                                <div class="card-qr-logo-placeholder">
                                    <div class="card-qr-logo-text">Smart<span style="color:#0f172a;">HR</span></div>
                                    <div class="card-qr-tagline">Troe System</div>
                                </div>
                            </div>

                            <div class="card-details-grid">
                                <div class="card-details-row">
                                    <span class="card-details-label">Joining Date</span>
                                    <span class="card-details-val" id="card-back-joining">—</span>
                                </div>
                                <div class="card-details-row">
                                    <span class="card-details-label">Blood Group</span>
                                    <span class="card-details-val" id="card-back-blood">—</span>
                                </div>
                                <div class="card-details-row">
                                    <span class="card-details-label">Work Email</span>
                                    <span class="card-details-val" id="card-back-email">—</span>
                                </div>
                                <div class="card-details-row">
                                    <span class="card-details-label">Emergency Contact</span>
                                    <span class="card-details-val" id="card-back-emergency">—</span>
                                </div>
                            </div>

                            <div class="card-property-footer">
                                Property of Troe System. If found, please return to the Corporate HR Department. Scan QR to verify.
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Interactive Controls --}}
                <div class="d-flex flex-column gap-2.5">
                    <button class="btn btn-smarthr-outline w-100 d-flex align-items-center justify-content-center gap-2" onclick="toggleCardFlip()">
                        <i class="bi bi-arrow-left-right"></i> Flip Card (Rotate 3D)
                    </button>
                    
                    <div class="row g-2">
                        <div class="col-6">
                            <form action="" method="POST" id="download-single-form">
                                @csrf
                                <button type="submit" class="btn btn-sm border bg-white text-dark w-100 py-2 d-flex align-items-center justify-content-center gap-1.5 fw-semibold" id="download-pdf-btn">
                                    <i class="bi bi-download"></i> PDF
                                </button>
                            </form>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-sm border bg-white text-dark w-100 py-2 d-flex align-items-center justify-content-center gap-1.5 fw-semibold" onclick="printCard()">
                                <i class="bi bi-printer"></i> Print
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

{{-- Floating Bulk Action Bar --}}
<div class="floating-bulk-bar" id="bulk-actions-panel">
    <div class="d-flex align-items-center gap-2">
        <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle" style="width:28px; height:28px;">
            <i class="bi bi-check-lg" style="font-size: 13px;"></i>
        </div>
        <span class="fw-bold"><span id="selected-count">0</span> Employees Selected</span>
    </div>
    <div style="width:1px; height:24px; background:rgba(255,255,255,0.15)"></div>
    <form action="{{ route('employees.id-cards.bulk') }}" method="POST" id="bulk-download-form" class="m-0">
        @csrf
        <div id="bulk-uuids-container"></div>
        <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold shadow-sm d-flex align-items-center gap-1.5" style="border-radius:100px;">
            <i class="bi bi-file-earmark-pdf-fill"></i> Generate Bulk ID cards
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Keep track of card flip status
    let isFlipped = false;
    let selectedEmployeeUuid = '';

    $(document).ready(function() {
        // Automatically preview the first employee on the table if available
        const firstRow = $('.employee-table-row').first();
        if (firstRow.length > 0) {
            const uuid = firstRow.find('input.employee-select-checkbox').val();
            selectEmployeeForPreview(uuid);
        }

        // Selection checkbox triggers
        $('#select-all-checkbox').change(function() {
            const checked = $(this).prop('checked');
            $('.employee-select-checkbox').prop('checked', checked);
            toggleBulkActionBar();
        });

        $('.employee-select-checkbox').change(function() {
            toggleBulkActionBar();
            
            // Check if all rows are selected to update head checkbox
            const allChecked = $('.employee-select-checkbox:checked').length === $('.employee-select-checkbox').length;
            $('#select-all-checkbox').prop('checked', allChecked);
        });
    });

    // Toggle 3D card rotation flip
    function toggleCardFlip() {
        const card = document.getElementById('preview-badge-3d');
        if (card) {
            isFlipped = !isFlipped;
            if (isFlipped) {
                card.classList.add('flipped');
            } else {
                card.classList.remove('flipped');
            }
        }
    }

    // Load employee details into the interactive 3D card preview
    function selectEmployeeForPreview(uuid) {
        if (!uuid) return;
        selectedEmployeeUuid = uuid;

        // Highlight selected row in table
        $('.employee-table-row').removeClass('employee-row-active');
        $(`#row-${uuid}`).addClass('employee-row-active');

        // Fetch element data store
        const dataEl = document.getElementById(`data-${uuid}`);
        if (!dataEl) return;

        const name = dataEl.getAttribute('data-name');
        const code = dataEl.getAttribute('data-code');
        const designation = dataEl.getAttribute('data-designation');
        const department = dataEl.getAttribute('data-department');
        const photo = dataEl.getAttribute('data-photo');
        const initials = dataEl.getAttribute('data-initials');
        const colorClass = dataEl.getAttribute('data-colorclass');
        const qr = dataEl.getAttribute('data-qr');
        const joining = dataEl.getAttribute('data-joining');
        const blood = dataEl.getAttribute('data-blood');
        const email = dataEl.getAttribute('data-email');
        const emergency = dataEl.getAttribute('data-emergency');

        // Front Face Swap
        document.getElementById('card-front-name').textContent = name;
        document.getElementById('card-front-title').textContent = designation;
        document.getElementById('card-front-dept').textContent = department;
        document.getElementById('card-front-code').textContent = code;

        const photoEl = document.getElementById('card-front-photo');
        const initialsEl = document.getElementById('card-front-avatar-initials');

        if (photo) {
            photoEl.src = photo;
            photoEl.classList.remove('d-none');
            initialsEl.classList.add('d-none');
        } else {
            initialsEl.className = `avatar-circle-sm border border-2 d-flex ${colorClass}`;
            initialsEl.textContent = initials;
            photoEl.classList.add('d-none');
            initialsEl.classList.remove('d-none');
            initialsEl.style.width = '60px';
            initialsEl.style.height = '60px';
            initialsEl.style.fontSize = '22px';
        }

        // Back Face Swap
        const qrEl = document.getElementById('card-back-qr');
        const noQrEl = document.getElementById('card-back-no-qr');
        
        if (qr) {
            qrEl.src = qr;
            qrEl.classList.remove('d-none');
            noQrEl.classList.add('d-none');
        } else {
            qrEl.classList.add('d-none');
            noQrEl.classList.remove('d-none');
            noQrEl.className = 'alert alert-warning py-1 px-2 mb-0 text-center d-flex align-items-center justify-content-center';
        }

        document.getElementById('card-back-joining').textContent = joining;
        document.getElementById('card-back-blood').textContent = blood;
        document.getElementById('card-back-email').textContent = email;
        document.getElementById('card-back-emergency').textContent = emergency;

        // Form bindings updates
        const downloadForm = document.getElementById('download-single-form');
        downloadForm.action = `/employees/id-cards/${uuid}/download`;

        // Apply a subtle scale pulse animation to trigger visual confirmation
        const badge = document.getElementById('preview-badge-3d');
        badge.style.transform = isFlipped ? 'rotateY(180deg) scale(0.95)' : 'rotateY(0deg) scale(0.95)';
        setTimeout(() => {
            badge.style.transform = isFlipped ? 'rotateY(180deg) scale(1)' : 'rotateY(0deg) scale(1)';
        }, 150);
    }

    // Print currently selected ID badge
    function printCard() {
        if (!selectedEmployeeUuid) return;
        // Redirect to single ID card print route and trigger print
        const printUrl = `/employees/id-cards/${selectedEmployeeUuid}`;
        
        // Open printable badge view in small separate iframe/tab for standard browser print dialog
        const printWindow = window.open(printUrl, '_blank');
        printWindow.addEventListener('load', function() {
            printWindow.print();
        }, true);
    }

    // Toggle Bulk Print Floating Toolbar
    function toggleBulkActionBar() {
        const selectedCheckboxes = $('.employee-select-checkbox:checked');
        const selectedCount = selectedCheckboxes.length;
        const panel = document.getElementById('bulk-actions-panel');
        const countSpan = document.getElementById('selected-count');
        const uuidsContainer = document.getElementById('bulk-uuids-container');

        if (selectedCount > 0) {
            countSpan.textContent = selectedCount;
            
            // Build the dynamic inputs for the bulk form
            uuidsContainer.innerHTML = '';
            selectedCheckboxes.each(function() {
                const uuidInput = document.createElement('input');
                uuidInput.type = 'hidden';
                uuidInput.name = 'employee_uuids[]';
                uuidInput.value = $(this).val();
                uuidsContainer.appendChild(uuidInput);
            });

            panel.classList.add('show');
        } else {
            panel.classList.remove('show');
        }
    }
</script>
@endpush

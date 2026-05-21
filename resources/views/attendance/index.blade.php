@extends('layouts.app')

@section('title', 'Daily Attendance')

@section('content')
<div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
    <div>
        <h1 class="h2 display-font mb-1">Daily Attendance</h1>
        <div class="breadcrumb-custom">
            <i class="bi bi-house-door"></i>
            <span>/</span>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
            <span class="text-muted">Attendance</span>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2 w-100 w-sm-auto justify-content-sm-end">
        <div class="position-relative" style="min-width: 170px;">
            <input type="date" class="form-control form-control-sm" value="{{ $date }}" id="attendanceDate" style="padding-left: 36px;">
            <i class="bi bi-calendar3 position-absolute text-muted" style="left: 12px; top: 50%; transform: translateY(-50%); font-size: 14px;"></i>
        </div>
        <a href="{{ route('attendance.monthly') }}" class="btn btn-smarthr-outline shadow-sm">
            <i class="bi bi-calendar-range me-1.5"></i>Monthly Report
        </a>
        <a href="{{ route('attendance.qr-scanner') }}" class="btn btn-smarthr shadow-sm">
            <i class="bi bi-qr-code-scan me-1.5"></i>Clock Terminal
        </a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon success" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Present</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 20px;">{{ $stats['present'] ?? 0 }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon danger" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-person-x-fill"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Absent</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 20px;">{{ $stats['absent'] ?? 0 }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon warning" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-clock-fill"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Late Entry</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 20px;">{{ $stats['late'] ?? 0 }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon info" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-calendar2-minus-fill"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">On Leave</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 20px;">{{ $stats['on_leave'] ?? 0 }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Daily Attendance Card -->
<div class="smarthr-card border-light shadow-sm fade-in">
    <!-- Responsive Table -->
    <div class="table-container">
        <div class="table-responsive">
        <table class="table align-middle" id="attendanceTable">
            <thead>
                <tr>
                    <th>Employee Details</th>
                    <th>Department</th>
                    <th>Clock In</th>
                    <th>Clock Out</th>
                    <th>Total Hours</th>
                    <th>Status</th>
                    <th>Source</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                    @php
                        $statusColor = $att->status->color();
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="position-relative">
                                    <img src="{{ $att->employee->profile_photo_url }}" alt="{{ $att->employee->full_name }}" width="38" height="38" class="rounded-circle border border-2 border-white shadow-sm" style="object-fit: cover;">
                                    <span class="position-absolute bottom-0 end-0 p-1 bg-{{ $statusColor }} border border-light rounded-circle" style="width: 8px; height: 8px;"></span>
                                </div>
                                <div>
                                    <div class="fw-bold" style="font-size: 13.5px; color: var(--smarthr-dark);">
                                        {{ $att->employee->full_name }}
                                    </div>
                                    <div class="text-muted font-monospace" style="font-size: 11px;">
                                        {{ $att->employee->employee_code }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark" style="font-size: 13px;">
                                {{ $att->employee->department?->name ?? '—' }}
                            </div>
                        </td>
                        <td>
                            @if($att->check_in)
                                <div class="fw-semibold text-dark" style="font-size: 13px;">
                                    <i class="bi bi-box-arrow-in-right text-success me-1"></i>
                                    {{ $att->check_in->format('h:i A') }}
                                </div>
                            @else
                                <span class="text-muted" style="font-style: italic;">—</span>
                            @endif
                        </td>
                        <td>
                            @if($att->check_out)
                                <div class="fw-semibold text-dark" style="font-size: 13px;">
                                    <i class="bi bi-box-arrow-left text-danger me-1"></i>
                                    {{ $att->check_out->format('h:i A') }}
                                </div>
                            @else
                                <span class="text-muted" style="font-style: italic;">—</span>
                            @endif
                        </td>
                        <td>
                            @if($att->total_hours)
                                <span class="badge bg-light text-dark border font-monospace fw-bold" style="font-size: 11.5px; padding: 5px 9px;">
                                    <i class="bi bi-hourglass-split text-indigo me-1"></i>
                                    {{ $att->total_hours }} hrs
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-{{ $statusColor }}-subtle uppercase" style="font-size: 10.5px; padding: 5px 10px; font-weight: 700;">
                                {{ $att->status->label() }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border fw-medium" style="font-size: 11px; padding: 5px 9px; border-radius: 6px;">
                                <i class="bi bi-info-circle-fill text-muted me-1" style="font-size: 10px;"></i>
                                {{ $att->source->label() }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="empty-state">
                                <div class="empty-state-icon bg-light text-muted">
                                    <i class="bi bi-calendar2-x"></i>
                                </div>
                                <h5>No Attendance Records</h5>
                                <p>There are no recorded check-ins or timesheets submitted for this date ({{ \Carbon\Carbon::parse($date)->format('d M Y') }}).</p>
                                <a href="{{ route('attendance.qr-scanner') }}" class="btn btn-sm btn-smarthr">
                                    <i class="bi bi-qr-code-scan me-1"></i> Open Terminal Scanner
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#attendanceDate').on('change', function() { 
            window.location.href = '{{ route("attendance.index") }}?date=' + this.value; 
        });
    });
</script>
@endpush


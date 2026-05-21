@extends('layouts.app')

@section('title', 'Monthly Attendance')

@section('content')
<style>
    .bg-weekend-subtle {
        background-color: #f8fafc !important;
        color: var(--smarthr-text-muted) !important;
    }
</style>

<div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
    <div>
        <h1 class="h2 display-font mb-1">Monthly Timesheets</h1>
        <div class="breadcrumb-custom">
            <i class="bi bi-house-door"></i>
            <span>/</span>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
            <a href="{{ route('attendance.index') }}">Attendance</a>
            <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
            <span class="text-muted">Monthly Report</span>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('attendance.qr-scanner') }}" class="btn btn-smarthr shadow-sm">
            <i class="bi bi-qr-code-scan me-1.5"></i>Clock Terminal
        </a>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="smarthr-card border-light shadow-sm mb-4">
    <h5 class="fw-bold mb-3 border-bottom pb-2" style="font-size: 15px; color: var(--smarthr-dark);">
        <i class="bi bi-funnel-fill text-indigo me-2"></i>Configure Timesheet Parameters
    </h5>
    <form method="GET" action="{{ route('attendance.monthly') }}" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label" for="employeeSelect">Employee Staff Member <span class="text-danger">*</span></label>
            <div class="position-relative">
                <select name="employee_id" id="employeeSelect" class="form-select" required style="padding-left: 36px;">
                    <option value="">Select Employee</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ $employeeId == $emp->id ? 'selected' : '' }}>
                            {{ $emp->full_name }} ({{ $emp->employee_code }})
                        </option>
                    @endforeach
                </select>
                <i class="bi bi-person-badge position-absolute text-muted" style="left: 12px; top: 50%; transform: translateY(-50%); font-size: 14px;"></i>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <label class="form-label" for="monthSelect">Target Month</label>
            <div class="position-relative">
                <select name="month" id="monthSelect" class="form-select" style="padding-left: 36px;">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                        </option>
                    @endfor
                </select>
                <i class="bi bi-calendar-month position-absolute text-muted" style="left: 12px; top: 50%; transform: translateY(-50%); font-size: 14px;"></i>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <label class="form-label" for="yearInput">Target Year</label>
            <div class="position-relative">
                <input type="number" name="year" id="yearInput" class="form-control font-monospace" value="{{ $year }}" required style="padding-left: 36px;">
                <i class="bi bi-calendar-event position-absolute text-muted" style="left: 12px; top: 50%; transform: translateY(-50%); font-size: 14px;"></i>
            </div>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-smarthr w-100 shadow-sm">
                <i class="bi bi-search me-1"></i>Fetch Logs
            </button>
        </div>
    </form>
</div>

@if($employeeId && count($stats) > 0)
    <!-- Dynamic Statistics Grid -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-2.4 col-lg">
            <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3 bg-white">
                <div class="stat-icon success" style="width: 42px; height: 42px; font-size: 16px; border-radius: 10px; flex-shrink: 0;">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 10.5px; font-weight: 700; text-transform: uppercase;">Presents</div>
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 18px;">{{ $stats['present'] }}</h5>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2.4 col-lg">
            <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3 bg-white">
                <div class="stat-icon danger" style="width: 42px; height: 42px; font-size: 16px; border-radius: 10px; flex-shrink: 0;">
                    <i class="bi bi-person-x-fill"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 10.5px; font-weight: 700; text-transform: uppercase;">Absents</div>
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 18px;">{{ $stats['absent'] }}</h5>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2.4 col-lg">
            <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3 bg-white">
                <div class="stat-icon warning" style="width: 42px; height: 42px; font-size: 16px; border-radius: 10px; flex-shrink: 0;">
                    <i class="bi bi-alarm-fill"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 10.5px; font-weight: 700; text-transform: uppercase;">Late Entry</div>
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 18px;">{{ $stats['late'] }}</h5>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2.4 col-lg">
            <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3 bg-white">
                <div class="stat-icon info" style="width: 42px; height: 42px; font-size: 16px; border-radius: 10px; flex-shrink: 0;">
                    <i class="bi bi-calendar2-week-fill"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 10.5px; font-weight: 700; text-transform: uppercase;">Leaves</div>
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 18px;">{{ $stats['on_leave'] }}</h5>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3.2 col-lg">
            <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3 bg-white">
                <div class="stat-icon primary" style="width: 42px; height: 42px; font-size: 16px; border-radius: 10px; flex-shrink: 0;">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 10.5px; font-weight: 700; text-transform: uppercase;">Duty Hours</div>
                    <h5 class="fw-bold mb-0 text-indigo font-monospace" style="font-size: 18px;">{{ $stats['total_hours'] }} hrs</h5>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Monthly Timesheet Detail List -->
<div class="smarthr-card border-light shadow-sm fade-in">
    <!-- Responsive Timesheet Grid -->
    <div class="table-container">
        <div class="table-responsive">
        <table class="table align-middle" id="monthlyAttendanceTable">
            <thead>
                <tr>
                    <th>Date Details</th>
                    <th>Weekday</th>
                    <th>Clock In</th>
                    <th>Clock Out</th>
                    <th>Total Hours</th>
                    <th>Status Badge</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                    @php
                        $isWeekend = $att->date->isWeekend();
                        $statusColor = $att->status->color();
                    @endphp
                    <tr class="{{ $isWeekend ? 'bg-weekend-subtle' : '' }}">
                        <td>
                            <div class="fw-bold text-dark font-monospace" style="font-size: 13.5px;">
                                {{ $att->date->format('d M Y') }}
                            </div>
                        </td>
                        <td>
                            @if($isWeekend)
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-semibold text-muted" style="font-size: 13px;">{{ $att->date->format('l') }}</span>
                                    <span class="badge bg-secondary text-white font-monospace uppercase" style="font-size: 9px; padding: 2px 5px; font-weight: 800;">WE</span>
                                </div>
                            @else
                                <span class="fw-medium text-dark" style="font-size: 13px;">{{ $att->date->format('l') }}</span>
                            @endif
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
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="empty-state">
                                <div class="empty-state-icon bg-light text-muted">
                                    <i class="bi bi-calendar-week"></i>
                                </div>
                                @if($employeeId)
                                    <h5>No Timesheets Recorded</h5>
                                    <p>There are no attendance check-in records logged for this employee within the target month.</p>
                                @else
                                    <h5>Select Employee Dossier</h5>
                                    <p>Select a staff member from the search toolbar above to fetch their active monthly timesheets.</p>
                                @endif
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


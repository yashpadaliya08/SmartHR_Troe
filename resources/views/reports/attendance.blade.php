@extends('layouts.app')

@section('title', 'Attendance Summary Report')

@section('content')
<div class="fade-in">
    <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h1 class="h2 display-font mb-1">Attendance Summary Report</h1>
            <div class="breadcrumb-custom">
                <i class="bi bi-house-door"></i>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <a href="{{ route('reports.index') }}">Reports</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <span class="text-muted">Attendance</span>
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('reports.attendance', array_merge(request()->query(), ['export' => 'excel'])) }}"
               class="btn btn-sm btn-light border shadow-sm" style="font-size: 13px; font-weight: 600; color: #16a34a;">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
            </a>
            <a href="{{ route('reports.attendance', array_merge(request()->query(), ['export' => 'pdf'])) }}"
               class="btn btn-sm btn-light border shadow-sm" style="font-size: 13px; font-weight: 600; color: #dc2626;">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="smarthr-card shadow-sm mb-4">
        <form method="GET" action="{{ route('reports.attendance') }}" class="d-flex flex-wrap gap-3 align-items-end">
            <div style="min-width: 140px;">
                <label class="form-label">Month</label>
                <select name="month" class="form-select" onchange="this.form.submit()">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                    @endfor
                </select>
            </div>
            <div style="min-width: 110px;">
                <label class="form-label">Year</label>
                <select name="year" class="form-select" onchange="this.form.submit()">
                    @for($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="flex-grow-1" style="min-width: 200px;">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select" onchange="this.form.submit()">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <a href="{{ route('reports.attendance') }}" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
        </form>
    </div>

    {{-- Aggregate Summary Cards --}}
    @php
        $totalPresent  = collect($summary)->sum('present');
        $totalAbsent   = collect($summary)->sum('absent');
        $totalLate     = collect($summary)->sum('late');
        $totalOnLeave  = collect($summary)->sum('on_leave');
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="smarthr-card border-light shadow-sm p-3 text-center">
                <div class="text-success fw-bold" style="font-size: 28px;">{{ $totalPresent }}</div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Present</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smarthr-card border-light shadow-sm p-3 text-center">
                <div class="text-danger fw-bold" style="font-size: 28px;">{{ $totalAbsent }}</div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Absent</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smarthr-card border-light shadow-sm p-3 text-center">
                <div class="text-warning fw-bold" style="font-size: 28px;">{{ $totalLate }}</div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Late</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smarthr-card border-light shadow-sm p-3 text-center">
                <div class="text-info fw-bold" style="font-size: 28px;">{{ $totalOnLeave }}</div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">On Leave</div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-container">
        <div class="table-responsive">
            <table class="table align-middle" id="attendanceReportTable">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th class="text-center text-success">Present</th>
                        <th class="text-center text-danger">Absent</th>
                        <th class="text-center text-warning">Late</th>
                        <th class="text-center">Half-Day</th>
                        <th class="text-center text-info">On Leave</th>
                        <th class="text-center">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($summary as $row)
                        @php $total = max($row['total_days'], 1); @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $row['employee']->profile_photo_url }}" alt="{{ $row['employee']->full_name }}"
                                         class="rounded-circle border" width="36" height="36" style="object-fit: cover;">
                                    <div>
                                        <div class="fw-semibold text-dark" style="font-size: 13px;">{{ $row['employee']->full_name }}</div>
                                        <div class="text-muted font-monospace" style="font-size: 11px;">{{ $row['employee']->employee_code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $row['employee']->department?->name ?? '—' }}</td>
                            <td class="text-center"><span class="fw-bold text-success">{{ $row['present'] }}</span></td>
                            <td class="text-center"><span class="fw-bold text-danger">{{ $row['absent'] }}</span></td>
                            <td class="text-center"><span class="fw-bold text-warning">{{ $row['late'] }}</span></td>
                            <td class="text-center">{{ $row['half_day'] }}</td>
                            <td class="text-center"><span class="text-info fw-semibold">{{ $row['on_leave'] }}</span></td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border fw-bold">{{ $row['total_days'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="bi bi-calendar-check"></i></div>
                                    <h5>No attendance records found for this period</h5>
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

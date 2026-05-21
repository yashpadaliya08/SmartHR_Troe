@extends('layouts.app')

@section('title', 'Leave Balance Report')

@section('content')
<div class="fade-in">
    <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h1 class="h2 display-font mb-1">Leave Balance Report</h1>
            <div class="breadcrumb-custom">
                <i class="bi bi-house-door"></i>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <a href="{{ route('reports.index') }}">Reports</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <span class="text-muted">Leave Balances</span>
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('reports.leave-balances', array_merge(request()->query(), ['export' => 'excel'])) }}"
               class="btn btn-sm btn-light border shadow-sm" style="font-size: 13px; font-weight: 600; color: #16a34a;">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
            </a>
            <a href="{{ route('reports.leave-balances', array_merge(request()->query(), ['export' => 'pdf'])) }}"
               class="btn btn-sm btn-light border shadow-sm" style="font-size: 13px; font-weight: 600; color: #dc2626;">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
            </a>
        </div>
    </div>

    {{-- Filter --}}
    <div class="smarthr-card shadow-sm mb-4">
        <form method="GET" action="{{ route('reports.leave-balances') }}" class="d-flex align-items-end gap-3">
            <div class="flex-grow-1" style="min-width: 200px;">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select" onchange="this.form.submit()">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <a href="{{ route('reports.leave-balances') }}" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
        </form>
    </div>

    {{-- Table --}}
    <div class="table-container">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        @foreach($employees->first()?->leaveBalances ?? [] as $bal)
                            <th class="text-center" style="min-width: 110px;">{{ $bal->leaveType?->name ?? 'Leave' }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $emp->profile_photo_url }}" alt="{{ $emp->full_name }}"
                                         class="rounded-circle border" width="36" height="36" style="object-fit: cover;">
                                    <div>
                                        <div class="fw-semibold text-dark" style="font-size: 13px;">{{ $emp->full_name }}</div>
                                        <div class="text-muted font-monospace" style="font-size: 11px;">{{ $emp->employee_code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $emp->department?->name ?? '—' }}</td>
                            @foreach($emp->leaveBalances as $bal)
                                <td class="text-center">
                                    <div class="d-flex flex-column align-items-center" style="font-size: 12px;">
                                        <span class="fw-bold text-success" style="font-size: 16px;">{{ number_format($bal->balance, 0) }}</span>
                                        <span class="text-muted">/ {{ number_format($bal->entitled, 0) }}</span>
                                        @if($bal->carry_forward > 0)
                                            <span class="badge bg-info-subtle text-info" style="font-size: 10px;">+{{ $bal->carry_forward }} CF</span>
                                        @endif
                                    </div>
                                </td>
                            @endforeach
                            @if($emp->leaveBalances->isEmpty())
                                <td colspan="10" class="text-center text-muted" style="font-size: 12px;">No leave balances assigned</td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="bi bi-calendar-x"></i></div>
                                    <h5>No employees found</h5>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="text-muted mt-2" style="font-size: 11.5px;">
        <i class="bi bi-info-circle me-1"></i> Format: <strong>Balance / Entitled</strong> &nbsp;&bull;&nbsp; CF = Carry Forward days
    </div>
</div>
@endsection

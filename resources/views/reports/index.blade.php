@extends('layouts.app')

@section('title', 'Reports & Analytics — SmartHR')

@push('styles')
<style>
    .report-card {
        background: var(--smarthr-card-bg);
        border: 1px solid var(--smarthr-border);
        border-radius: var(--smarthr-radius-lg);
        padding: 0;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }
    .report-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--smarthr-shadow-hover);
    }
    .report-card.blue   { border-top: 4px solid #4f46e5; }
    .report-card.green  { border-top: 4px solid #10b981; }
    .report-card.amber  { border-top: 4px solid #f59e0b; }
    .report-card.red    { border-top: 4px solid #ef4444; }

    .report-card-body {
        padding: 24px 24px 16px;
    }
    .report-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 14px;
    }
    .report-icon.blue  { background: #e0e7ff; color: #4f46e5; }
    .report-icon.green { background: #d1fae5; color: #10b981; }
    .report-icon.amber { background: #fef3c7; color: #f59e0b; }
    .report-icon.red   { background: #fee2e2; color: #ef4444; }

    .report-card-footer {
        border-top: 1px solid var(--smarthr-border);
        padding: 12px 16px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .btn-view-report {
        flex-grow: 1;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        background: white;
        border: 1px solid var(--smarthr-border);
        color: var(--smarthr-dark);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.2s;
    }
    .btn-view-report:hover {
        background: #f1f5f9;
        color: var(--smarthr-primary);
        text-decoration: none;
    }
    .btn-export {
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s;
        white-space: nowrap;
    }
    .btn-export.excel { color: #16a34a; border-color: #bbf7d0; background: #f0fdf4; }
    .btn-export.excel:hover { background: #dcfce7; text-decoration: none; }
    .btn-export.pdf   { color: #dc2626; border-color: #fecaca; background: #fff1f2; }
    .btn-export.pdf:hover { background: #fee2e2; text-decoration: none; }
</style>
@endpush

@section('content')
<div class="fade-in">
    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1 class="h2 display-font mb-1">Reports & Analytics</h1>
            <div class="breadcrumb-custom">
                <i class="bi bi-house-door"></i>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <span class="text-muted">Reports</span>
            </div>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
                <div class="stat-icon primary" style="width:44px;height:44px;font-size:18px;border-radius:10px;flex-shrink:0;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase" style="font-size:10px;font-weight:700;">Employees</div>
                    <h4 class="fw-bold mb-0 text-dark" style="font-size:22px;">{{ $stats['total_employees'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
                <div class="stat-icon success" style="width:44px;height:44px;font-size:18px;border-radius:10px;flex-shrink:0;">
                    <i class="bi bi-building"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase" style="font-size:10px;font-weight:700;">Departments</div>
                    <h4 class="fw-bold mb-0 text-dark" style="font-size:22px;">{{ $stats['total_departments'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
                <div class="stat-icon warning" style="width:44px;height:44px;font-size:18px;border-radius:10px;flex-shrink:0;">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase" style="font-size:10px;font-weight:700;">Payroll Runs</div>
                    <h4 class="fw-bold mb-0 text-dark" style="font-size:22px;">{{ $stats['total_payrolls'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
                <div class="stat-icon danger" style="width:44px;height:44px;font-size:18px;border-radius:10px;flex-shrink:0;">
                    <i class="bi bi-calendar-x"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase" style="font-size:10px;font-weight:700;">Pending Leaves</div>
                    <h4 class="fw-bold mb-0 text-dark" style="font-size:22px;">{{ $stats['pending_leaves'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Report Cards --}}
    <div class="row g-4">

        {{-- Employee Directory --}}
        <div class="col-md-6 col-xl-3">
            <div class="report-card blue shadow-sm h-100">
                <div class="report-card-body">
                    <div class="report-icon blue">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h5 class="fw-bold display-font mb-1" style="font-size:17px;color:var(--smarthr-dark);">
                        Employee Directory
                    </h5>
                    <p class="text-muted mb-0" style="font-size:12.5px;line-height:1.5;">
                        Full staff listing with department, designation, employment type, and joining date.
                    </p>
                </div>
                <div class="report-card-footer">
                    <a href="{{ route('reports.employees') }}" class="btn-view-report" id="btn-view-employees">
                        <i class="bi bi-eye"></i> View Report
                    </a>
                    <a href="{{ route('reports.employees', ['export' => 'excel']) }}" class="btn-export excel" id="btn-excel-employees">
                        <i class="bi bi-file-earmark-excel-fill"></i> Excel
                    </a>
                    <a href="{{ route('reports.employees', ['export' => 'pdf']) }}" class="btn-export pdf" id="btn-pdf-employees">
                        <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                    </a>
                </div>
            </div>
        </div>

        {{-- Attendance --}}
        <div class="col-md-6 col-xl-3">
            <div class="report-card green shadow-sm h-100">
                <div class="report-card-body">
                    <div class="report-icon green">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                    <h5 class="fw-bold display-font mb-1" style="font-size:17px;color:var(--smarthr-dark);">
                        Attendance Summary
                    </h5>
                    <p class="text-muted mb-0" style="font-size:12.5px;line-height:1.5;">
                        Monthly attendance breakdown per employee — present, absent, late, half-day.
                    </p>
                </div>
                <div class="report-card-footer">
                    <a href="{{ route('reports.attendance') }}" class="btn-view-report" id="btn-view-attendance">
                        <i class="bi bi-eye"></i> View Report
                    </a>
                    <a href="{{ route('reports.attendance', ['export' => 'excel']) }}" class="btn-export excel" id="btn-excel-attendance">
                        <i class="bi bi-file-earmark-excel-fill"></i> Excel
                    </a>
                    <a href="{{ route('reports.attendance', ['export' => 'pdf']) }}" class="btn-export pdf" id="btn-pdf-attendance">
                        <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                    </a>
                </div>
            </div>
        </div>

        {{-- Payroll --}}
        <div class="col-md-6 col-xl-3">
            <div class="report-card amber shadow-sm h-100">
                <div class="report-card-body">
                    <div class="report-icon amber">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <h5 class="fw-bold display-font mb-1" style="font-size:17px;color:var(--smarthr-dark);">
                        Payroll Summary
                    </h5>
                    <p class="text-muted mb-0" style="font-size:12.5px;line-height:1.5;">
                        Period-wise payroll totals — gross, deductions, and net salary disbursed.
                    </p>
                </div>
                <div class="report-card-footer">
                    <a href="{{ route('reports.payroll') }}" class="btn-view-report" id="btn-view-payroll">
                        <i class="bi bi-eye"></i> View Report
                    </a>
                    <a href="{{ route('reports.payroll', ['export' => 'excel']) }}" class="btn-export excel" id="btn-excel-payroll">
                        <i class="bi bi-file-earmark-excel-fill"></i> Excel
                    </a>
                    <a href="{{ route('reports.payroll', ['export' => 'pdf']) }}" class="btn-export pdf" id="btn-pdf-payroll">
                        <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                    </a>
                </div>
            </div>
        </div>

        {{-- Leave Balances --}}
        <div class="col-md-6 col-xl-3">
            <div class="report-card red shadow-sm h-100">
                <div class="report-card-body">
                    <div class="report-icon red">
                        <i class="bi bi-calendar-x-fill"></i>
                    </div>
                    <h5 class="fw-bold display-font mb-1" style="font-size:17px;color:var(--smarthr-dark);">
                        Leave Balances
                    </h5>
                    <p class="text-muted mb-0" style="font-size:12.5px;line-height:1.5;">
                        Remaining leave entitlements per employee across all leave types.
                    </p>
                </div>
                <div class="report-card-footer">
                    <a href="{{ route('reports.leave-balances') }}" class="btn-view-report" id="btn-view-leave">
                        <i class="bi bi-eye"></i> View Report
                    </a>
                    <a href="{{ route('reports.leave-balances', ['export' => 'excel']) }}" class="btn-export excel" id="btn-excel-leave">
                        <i class="bi bi-file-earmark-excel-fill"></i> Excel
                    </a>
                    <a href="{{ route('reports.leave-balances', ['export' => 'pdf']) }}" class="btn-export pdf" id="btn-pdf-leave">
                        <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

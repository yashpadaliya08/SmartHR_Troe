@extends('layouts.app')

@section('title', 'Payroll — ' . $payroll->period)

@section('content')
<div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
    <div>
        <h1 class="h2 display-font mb-1">{{ $payroll->period }} Payroll Period</h1>
        <div class="breadcrumb-custom">
            <i class="bi bi-house-door"></i>
            <span>/</span>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
            <a href="{{ route('payroll.index') }}">Payroll</a>
            <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
            <span class="text-muted">{{ $payroll->period }} Dossier</span>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2 align-items-center">
        <a href="{{ route('payroll.index') }}" class="btn btn-smarthr-outline">
            <i class="bi bi-arrow-left me-1.5"></i>Back to Periods
        </a>
        <span class="badge bg-{{ $payroll->status->color() }}-subtle text-{{ $payroll->status->color() }} border border-{{ $payroll->status->color() }}-subtle px-3 py-2 fs-7" 
              style="border-radius: 8px; font-weight: 600; letter-spacing: 0.3px;" id="payrollStatusBadge">
            {{ $payroll->status->label() }}
        </span>
    </div>
</div>

<!-- Payroll Period Metrics -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon info" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Total Employees</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 18px;">{{ $payroll->total_employees }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon primary" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-bank"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Total Gross</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 18px;">₹{{ number_format($payroll->total_gross, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon danger" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-wallet2"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Total Deductions</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 18px;">₹{{ number_format($payroll->total_deductions, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon success" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Total Net Pay</div>
                <h4 class="fw-bold mb-0 text-success" style="font-size: 18px;">₹{{ number_format($payroll->total_net, 2) }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Employee Itemized Payroll Card -->
<div class="smarthr-card border-light shadow-sm fade-in">
    <div class="p-3.5 border-bottom bg-light bg-opacity-40 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-dark" style="font-size: 14.5px;"><i class="bi bi-list-task text-indigo me-2"></i>Itemized Payslip Computations</h5>
        <div class="text-muted small">Period: <strong>{{ $payroll->period }}</strong></div>
    </div>
    
    <div class="table-container">
        <div class="table-responsive">
            <table class="table align-middle" id="payrollItemsTable">
                <thead>
                    <tr>
                        <th>Employee Details</th>
                        <th>Department</th>
                        <th>Days (Work/Pres)</th>
                        <th>Gross Salary</th>
                        <th>Deductions</th>
                        <th>Tax Amount</th>
                        <th>Net Payout</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2.5">
                                @php
                                    $nameParts = explode(' ', $item->employee->full_name);
                                    $initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
                                    $bgColors = ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899'];
                                    $bgColor = $bgColors[abs(crc32($item->employee->uuid ?? $item->employee->id)) % count($bgColors)];
                                @endphp
                                <div class="d-none d-sm-flex align-items-center justify-content-center text-white fw-bold shadow-sm" 
                                     style="width: 38px; height: 38px; border-radius: 50%; font-size: 13px; background-color: {{ $bgColor }}; flex-shrink: 0;">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark" style="font-size: 13.5px;">{{ $item->employee->full_name }}</div>
                                    <div style="font-size: 11px;" class="text-muted"><i class="bi bi-hash"></i>{{ $item->employee->employee_code }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($item->employee->department)
                                <span class="badge bg-light text-dark border px-2 py-1" style="border-radius: 6px; font-weight: 500;">
                                    {{ $item->employee->department->name }}
                                </span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="text-dark fw-semibold" style="font-size: 12.5px;">
                                {{ $item->working_days }} / <span class="text-indigo">{{ $item->present_days }}</span>
                            </div>
                            <div class="text-muted" style="font-size: 10px;">Working / Present</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">₹{{ number_format($item->gross_salary, 2) }}</div>
                        </td>
                        <td>
                            <div class="text-danger">₹{{ number_format($item->total_deductions, 2) }}</div>
                        </td>
                        <td>
                            <div class="text-muted">₹{{ number_format($item->tax_amount, 2) }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-indigo" style="font-size: 14px;">₹{{ number_format($item->net_salary, 2) }}</div>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('payroll.payslip', ['employee_id' => $item->employee_id, 'month' => $payroll->month, 'year' => $payroll->year]) }}" 
                               class="btn btn-sm btn-smarthr px-2.5 py-1.5" style="border-radius: 8px;" title="View & Print Payslip">
                                <i class="bi bi-printer me-1"></i>Payslip
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection


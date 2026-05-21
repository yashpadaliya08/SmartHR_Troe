@extends('layouts.app')

@section('title', 'Payroll Summary Report')

@section('content')
<div class="fade-in">
    <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h1 class="h2 display-font mb-1">Payroll Summary Report</h1>
            <div class="breadcrumb-custom">
                <i class="bi bi-house-door"></i>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <a href="{{ route('reports.index') }}">Reports</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <span class="text-muted">Payroll</span>
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('reports.payroll', array_merge(request()->query(), ['export' => 'excel'])) }}"
               class="btn btn-sm btn-light border shadow-sm" style="font-size: 13px; font-weight: 600; color: #16a34a;">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
            </a>
            <a href="{{ route('reports.payroll', array_merge(request()->query(), ['export' => 'pdf'])) }}"
               class="btn btn-sm btn-light border shadow-sm" style="font-size: 13px; font-weight: 600; color: #dc2626;">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
            </a>
        </div>
    </div>

    {{-- Filter by Year --}}
    <div class="smarthr-card shadow-sm mb-4">
        <form method="GET" action="{{ route('reports.payroll') }}" class="d-flex align-items-end gap-3">
            <div style="min-width: 140px;">
                <label class="form-label">Filter by Year</label>
                <select name="year" class="form-select" onchange="this.form.submit()">
                    <option value="">All Years</option>
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <a href="{{ route('reports.payroll') }}" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
        </form>
    </div>

    {{-- Aggregate --}}
    @php
        $grandGross      = collect($summary)->sum('total_gross');
        $grandDeductions = collect($summary)->sum('total_deductions');
        $grandNet        = collect($summary)->sum('total_net');
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="smarthr-card border-light shadow-sm p-3 text-center">
                <div class="text-dark fw-bold" style="font-size: 22px;">₹{{ number_format($grandGross, 0) }}</div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Total Gross</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="smarthr-card border-light shadow-sm p-3 text-center">
                <div class="text-danger fw-bold" style="font-size: 22px;">₹{{ number_format($grandDeductions, 0) }}</div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Total Deductions</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="smarthr-card border-light shadow-sm p-3 text-center">
                <div class="text-success fw-bold" style="font-size: 22px;">₹{{ number_format($grandNet, 0) }}</div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Total Net Disbursed</div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-container">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Period</th>
                        <th>Status</th>
                        <th class="text-end">Employees</th>
                        <th class="text-end">Gross (₹)</th>
                        <th class="text-end">Deductions (₹)</th>
                        <th class="text-end">Net Pay (₹)</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($summary as $row)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark" style="font-size: 14px;">{{ $row['payroll']->period }}</div>
                                <div class="text-muted font-monospace" style="font-size: 11px;">
                                    {{ $row['payroll']->year }}
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $row['payroll']->status?->color() }}-subtle">
                                    {{ $row['payroll']->status?->label() ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="text-end fw-semibold">{{ $row['employee_count'] }}</td>
                            <td class="text-end text-dark fw-semibold">₹{{ number_format($row['total_gross'], 0) }}</td>
                            <td class="text-end text-danger fw-semibold">₹{{ number_format($row['total_deductions'], 0) }}</td>
                            <td class="text-end text-success fw-bold">₹{{ number_format($row['total_net'], 0) }}</td>
                            <td class="text-end">
                                <a href="{{ route('payroll.show', $row['payroll']->uuid) }}"
                                   class="btn btn-sm btn-light border" style="font-size: 12px;">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="bi bi-cash-stack"></i></div>
                                    <h5>No payroll records found</h5>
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

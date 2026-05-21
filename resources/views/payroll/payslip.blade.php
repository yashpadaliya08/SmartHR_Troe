@extends('layouts.app')

@section('title', 'Payslip — ' . $employee->full_name . ' · ' . $payroll->period)

@section('content')
<div class="container-fluid py-4 d-print-none">
    <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h2 display-font mb-1 text-dark">Employee Payslip</h1>
            <div class="breadcrumb-custom text-muted" style="font-size: 13px;">
                <i class="bi bi-house-door"></i>
                <span>/</span>
                <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a>
                <span class="mx-1">/</span>
                <a href="{{ route('payroll.index') }}" class="text-decoration-none text-muted">Payroll</a>
                <span class="mx-1">/</span>
                <span class="text-dark fw-medium">Payslip</span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-smarthr-outline px-3" onclick="window.print()">
                <i class="bi bi-printer me-1.5"></i>🖨️ Print Payslip
            </button>
            
            <form action="{{ route('payroll.payslip.download') }}" method="POST" class="d-inline">
                @csrf
                <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                <input type="hidden" name="month" value="{{ $payroll->month }}">
                <input type="hidden" name="year" value="{{ $payroll->year }}">
                <button type="submit" class="btn btn-smarthr px-3 shadow-sm">
                    <i class="bi bi-download me-1.5"></i>⬇️ Download PDF
                </button>
            </form>
        </div>
    </div>
</div>

<div class="container-fluid">
    <!-- Payslip Card -->
    <div class="position-relative bg-white border rounded-lg shadow-sm mx-auto p-4 p-md-5 overflow-hidden" 
         style="max-width: 900px; border-color: var(--smarthr-border); border-radius: var(--smarthr-radius-lg);">
        
        <!-- Watermark "PAID" for disbursed payroll status -->
        @if($payrollItem->status === 'disbursed' || $payroll->status === 'disbursed')
            <div class="watermark-paid d-print-flex">PAID</div>
        @endif

        <!-- Branded Header -->
        <div class="row align-items-center border-bottom pb-4 mb-4" style="border-bottom: 2px solid #eeeff2 !important;">
            <div class="col-sm-7 mb-3 mb-sm-0">
                <div class="d-flex align-items-center gap-3">
                    <!-- Branded Logo Placeholder -->
                    <div class="d-flex align-items-center justify-content-center text-white shadow-sm" 
                         style="width: 54px; height: 54px; border-radius: 14px; background: linear-gradient(135deg, var(--smarthr-primary) 0%, #7c3aed 100%); font-size: 24px; font-weight: 800; font-family: 'Outfit', sans-serif;">
                        S
                    </div>
                    <div>
                        <h3 class="fw-extrabold mb-0 text-dark" style="letter-spacing: -0.5px; font-family: 'Outfit', sans-serif;">
                            <span style="color: var(--smarthr-primary);">Smart</span><span class="text-dark">HR</span>
                        </h3>
                        <p class="text-muted small mb-0"><i class="bi bi-building me-1"></i>{{ config('app.name', 'Troe System') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-5 text-sm-end">
                <span class="badge py-1.5 px-3 rounded-pill fw-semibold text-uppercase tracking-wider mb-2
                    @if($payrollItem->status === 'disbursed') bg-success text-white
                    @elseif($payrollItem->status === 'computed') bg-info text-dark
                    @elseif($payrollItem->status === 'processing') bg-primary text-white
                    @else bg-secondary text-white @endif" style="font-size: 11px;">
                    {{ $payrollItem->status ?? 'Draft' }}
                </span>
                <div class="text-muted small">Run ID: <strong class="text-dark font-monospace">{{ substr($payrollItem->uuid, 0, 8) }}</strong></div>
            </div>
        </div>

        <!-- Details Column Grid -->
        <div class="row g-4 mb-4">
            <!-- Left: Employee Details -->
            <div class="col-md-6 border-end" style="border-right: 1px solid #eeeff2 !important;">
                <h6 class="fw-bold text-uppercase text-muted tracking-wider mb-3" style="font-size: 11px;">Employee Profile</h6>
                <table class="table table-sm table-borderless mb-0" style="font-size: 13.5px;">
                    <tr>
                        <td class="text-muted ps-0 py-1" style="width: 130px;">Name:</td>
                        <td class="text-dark fw-bold py-1">{{ $employee->full_name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted ps-0 py-1">Employee Code:</td>
                        <td class="text-dark py-1 font-monospace">{{ $employee->employee_code }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted ps-0 py-1">Department:</td>
                        <td class="text-dark py-1">{{ $employee->department?->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted ps-0 py-1">Designation:</td>
                        <td class="text-dark py-1">{{ $employee->designation?->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted ps-0 py-1">Bank Account:</td>
                        <td class="text-dark py-1 font-monospace">
                            @php 
                                $bank = $employee->primaryBankDetail;
                            @endphp
                            @if($bank)
                                {{ $bank->bank_name }} (•••• {{ substr($bank->account_number, -4) }})
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Right: Pay Period Details -->
            <div class="col-md-6 ps-md-4">
                <h6 class="fw-bold text-uppercase text-muted tracking-wider mb-3" style="font-size: 11px;">Pay Run Details</h6>
                <table class="table table-sm table-borderless mb-0" style="font-size: 13.5px;">
                    <tr>
                        <td class="text-muted ps-0 py-1" style="width: 130px;">Statement Month:</td>
                        <td class="text-dark fw-bold py-1">{{ $payroll->period }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted ps-0 py-1">Payroll Status:</td>
                        <td class="text-dark py-1 text-capitalize fw-semibold">{{ $payroll->status }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted ps-0 py-1">Payment Date:</td>
                        <td class="text-dark py-1 font-monospace">{{ $payrollItem->updated_at->format('d-M-Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted ps-0 py-1">Payment Mode:</td>
                        <td class="text-dark py-1">Bank Transfer</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Attendance Summary Row -->
        <div class="row g-2 mb-4 text-center border-top border-bottom py-3" style="border-top: 1px solid #eeeff2 !important; border-bottom: 1px solid #eeeff2 !important; background-color: #f8fafc;">
            <div class="col-4">
                <span class="text-muted small d-block">Days Worked</span>
                <strong class="text-dark font-monospace" style="font-size: 15px;">{{ number_format($daysWorked, 1) }}</strong>
            </div>
            <div class="col-4 border-start border-end">
                <span class="text-muted small d-block">LOP Days</span>
                <strong class="text-danger font-monospace" style="font-size: 15px;">{{ number_format($lopDays, 1) }}</strong>
            </div>
            <div class="col-4">
                <span class="text-muted small d-block">Paid Days</span>
                <strong class="text-success font-monospace" style="font-size: 15px;">{{ number_format($paidDays, 1) }}</strong>
            </div>
        </div>

        <!-- Ledger Split Table Row -->
        <div class="row g-4 mb-4">
            <!-- Left Earning Component -->
            <div class="col-md-6">
                <div class="card shadow-none h-100" style="border: 1px solid #eeeff2;">
                    <div class="card-header bg-light py-2 px-3">
                        <h6 class="mb-0 fw-bold text-success" style="font-size: 12px;"><i class="bi bi-plus-circle me-1"></i>Earnings Component</h6>
                    </div>
                    <div class="card-body p-3">
                        <table class="table table-sm table-borderless mb-0" style="font-size: 13px;">
                            <thead>
                                <tr class="border-bottom" style="font-size: 11px;">
                                    <th class="text-muted ps-0 py-1 text-uppercase">Description</th>
                                    <th class="text-muted py-1 text-end text-uppercase">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($earnings as $item)
                                    <tr>
                                        <td class="ps-0 py-2">{{ $item['name'] }}</td>
                                        <td class="py-2 text-end font-monospace">₹{{ number_format($item['amount'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Deduction Component -->
            <div class="col-md-6">
                <div class="card shadow-none h-100" style="border: 1px solid #eeeff2;">
                    <div class="card-header bg-light py-2 px-3">
                        <h6 class="mb-0 fw-bold text-danger" style="font-size: 12px;"><i class="bi bi-dash-circle me-1"></i>Deductions Component</h6>
                    </div>
                    <div class="card-body p-3">
                        <table class="table table-sm table-borderless mb-0" style="font-size: 13px;">
                            <thead>
                                <tr class="border-bottom" style="font-size: 11px;">
                                    <th class="text-muted ps-0 py-1 text-uppercase">Description</th>
                                    <th class="text-muted py-1 text-end text-uppercase">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deductions as $item)
                                    <tr>
                                        <td class="ps-0 py-2">{{ $item['name'] }}</td>
                                        <td class="py-2 text-end font-monospace text-danger">₹{{ number_format($item['amount'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Footer Bar -->
        <div class="row g-0 rounded-lg overflow-hidden border mb-4" style="border-radius: 12px; border-color: #eeeff2;">
            <div class="col-md-4 bg-light border-end text-center py-3" style="border-right: 1px solid #eeeff2 !important;">
                <span class="text-muted small text-uppercase fw-semibold">Gross Earnings</span>
                <h5 class="fw-bold mb-0 text-dark mt-1 font-monospace">₹{{ number_format($grossPay, 2) }}</h5>
            </div>
            <div class="col-md-4 bg-light border-end text-center py-3" style="border-right: 1px solid #eeeff2 !important;">
                <span class="text-muted small text-uppercase fw-semibold">Total Deductions</span>
                <h5 class="fw-bold mb-0 text-danger mt-1 font-monospace">₹{{ number_format($totalDeductions, 2) }}</h5>
            </div>
            <div class="col-md-4 text-center py-3" style="background-color: #ecfdf5;">
                <span class="text-success small text-uppercase fw-bold">Net Pay</span>
                <h4 class="fw-extrabold mb-0 text-success mt-1 font-monospace">₹{{ number_format($netPay, 2) }}</h4>
            </div>
        </div>

        <!-- Net Salary Spellout -->
        <p class="text-muted small text-center mb-4">
            In Words: <strong class="text-dark text-capitalize font-monospace">{{ Number::spell((int)$netPay) }} rupees only</strong>
        </p>

        <!-- Signature Footer Grid -->
        <div class="row pt-4 border-top g-4" style="border-top: 1px dashed #e2e8f0 !important;">
            <div class="col-6 text-center">
                <div class="mx-auto border-bottom mb-2" style="width: 180px; height: 45px;"></div>
                <span class="fw-semibold text-dark d-block" style="font-size: 13px;">Employee Signature</span>
                <span class="text-muted small">Date: _________________</span>
            </div>
            <div class="col-6 text-center">
                <div class="mx-auto border-bottom mb-2 d-flex align-items-center justify-content-center fw-bold" style="width: 180px; height: 45px; font-family: 'Outfit', sans-serif; font-style: italic; color: var(--smarthr-primary); font-size: 14px;">
                    SmartHR Officer
                </div>
                <span class="fw-semibold text-dark d-block" style="font-size: 13px;">Authorized Signatory</span>
                <span class="text-muted small">Corporate HR Seal</span>
            </div>
        </div>
    </div>
</div>

<style>
/* Watermark for Disbursed Status */
.watermark-paid {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-30deg);
    font-size: 120px;
    font-weight: 900;
    color: rgba(16, 185, 129, 0.08);
    border: 10px solid rgba(16, 185, 129, 0.08);
    padding: 10px 40px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 10px;
    pointer-events: none;
    user-select: none;
    z-index: 10;
    display: flex;
}

@media print {
    /* Hide layout chrome and buttons */
    header,
    footer,
    nav,
    aside,
    .d-print-none,
    .page-header,
    .smarthr-sidebar,
    .smarthr-topbar {
        display: none !important;
    }
    
    .smarthr-main {
        margin: 0 !important;
        padding: 0 !important;
        background: transparent !important;
    }

    body {
        background-color: #ffffff !important;
        color: #000000 !important;
    }

    .container-fluid {
        padding: 0 !important;
    }

    /* Print margins */
    @page {
        size: A4 portrait;
        margin: 15mm;
    }

    /* Watermark display in print */
    .watermark-paid {
        display: flex !important;
    }
}
</style>
@endsection

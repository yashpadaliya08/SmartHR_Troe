@extends('layouts.app')

@section('title', 'Payroll')

@section('content')
@php
    $totalPeriods = \App\Models\Payroll::count();
    $totalPayout = \App\Models\Payroll::sum('total_net');
    $lockedPeriods = \App\Models\Payroll::where('status', \App\Enums\PayrollStatus::LOCKED)->count();
    $totalDeductions = \App\Models\Payroll::sum('total_deductions');
@endphp

<div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
    <div>
        <h1 class="h2 display-font mb-1">Payroll Management</h1>
        <div class="breadcrumb-custom">
            <i class="bi bi-house-door"></i>
            <span>/</span>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
            <span class="text-muted">Payroll Periods</span>
        </div>
    </div>
    <div>
        <button class="btn btn-smarthr shadow-sm" data-bs-toggle="modal" data-bs-target="#generateModal">
            <i class="bi bi-calculator me-1.5"></i>Generate Payroll Period
        </button>
    </div>
</div>

<!-- Payroll Aggregate Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon primary" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-wallet2"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Total Payouts</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 18px;">₹{{ number_format($totalPayout, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon danger" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-percent"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Total Deductions</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 18px;">₹{{ number_format($totalDeductions, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon success" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-calendar2-check"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Processed Periods</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 18px;">{{ $totalPeriods }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon dark" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-lock-fill"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Locked Periods</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 18px;">{{ $lockedPeriods }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Payroll Periods Grid -->
<div class="smarthr-card border-light shadow-sm fade-in">
    <div class="table-container">
        <div class="table-responsive">
            <table class="table align-middle" id="payrollTable">
                <thead>
                    <tr>
                        <th>Payroll Period</th>
                        <th>Processed Employees</th>
                        <th>Gross Wages</th>
                        <th>Deductions</th>
                        <th>Net Payout</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrolls as $payroll)
                    <tr id="payroll-row-{{ $payroll->uuid }}">
                        <td>
                            <div class="d-flex align-items-center gap-2.5">
                                <div class="d-flex align-items-center justify-content-center text-indigo fw-bold bg-indigo bg-opacity-10 border border-indigo border-opacity-15 shadow-sm" 
                                     style="width: 38px; height: 38px; border-radius: 10px; font-size: 16px; flex-shrink: 0;">
                                    <i class="bi bi-calendar3"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 14px;">{{ $payroll->period }}</div>
                                    <div style="font-size: 10.5px;" class="text-muted">ID: {{ substr($payroll->uuid, 0, 8) }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border px-2.5 py-1.5" style="border-radius: 6px; font-weight: 600;">
                                <i class="bi bi-people me-1 text-muted"></i>{{ $payroll->total_employees }} Employees
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">₹{{ number_format($payroll->total_gross, 2) }}</div>
                        </td>
                        <td>
                            <div class="text-danger fw-semibold">₹{{ number_format($payroll->total_deductions, 2) }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-indigo" style="font-size: 14.5px;">₹{{ number_format($payroll->total_net, 2) }}</div>
                        </td>
                        <td id="status-cell-{{ $payroll->uuid }}">
                            <span class="badge bg-{{ $payroll->status->color() }}-subtle text-{{ $payroll->status->color() }} border border-{{ $payroll->status->color() }}-subtle px-2.5 py-1.5" 
                                  style="border-radius: 6px; font-size: 11.5px; font-weight: 600; letter-spacing: 0.3px;">
                                {{ $payroll->status->label() }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1.5 align-items-center" id="actions-cell-{{ $payroll->uuid }}">
                                <a href="{{ route('payroll.show', $payroll->uuid) }}" class="btn btn-sm btn-smarthr-outline" style="border-radius: 8px;" title="View Period Dossier">
                                    <i class="bi bi-eye me-1"></i>View Details
                                </a>
                                
                                @if(in_array($payroll->status, [\App\Enums\PayrollStatus::COMPUTED, \App\Enums\PayrollStatus::REVIEWED]))
                                    <button class="btn btn-sm btn-dark shadow-sm" style="border-radius: 8px;" onclick="lockPayroll('{{ $payroll->uuid }}')" title="Lock Payroll Period">
                                        <i class="bi bi-lock-fill me-1"></i>Lock
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="text-muted mb-3"><i class="bi bi-calculator" style="font-size: 40px; opacity: 0.5;"></i></div>
                            <h6 class="fw-semibold text-secondary">No payroll periods generated</h6>
                            <p class="text-muted small mb-0">Generate a payroll period for your active employee base to begin processing wages.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($payrolls->hasPages())
    <div class="p-3 border-top d-flex justify-content-between align-items-center">
        <div class="text-muted small">
            Showing {{ $payrolls->firstItem() }} to {{ $payrolls->lastItem() }} of {{ $payrolls->total() }} entries
        </div>
        <div>
            {{ $payrolls->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>

<!-- Generate Payroll Modal -->
<div class="modal fade" id="generateModal" tabindex="-1" aria-labelledby="generateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-bottom bg-light bg-opacity-40 p-4">
                <div class="d-flex align-items-center gap-2.5">
                    <div class="d-flex align-items-center justify-content-center text-white bg-indigo shadow-sm" 
                         style="width: 36px; height: 36px; border-radius: 10px; font-size: 16px;">
                        <i class="bi bi-calculator"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark" id="generateModalLabel">Generate Payroll Period</h5>
                        <p class="text-muted small mb-0" style="font-size: 11px;">Create a new cycle to compute salaries.</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('payroll.generate') }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold text-dark">Month <span class="text-danger">*</span></label>
                            <select name="month" class="form-select" required>
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ now()->month == $m ? 'selected' : '' }}>
                                        {{ date('F', mktime(0,0,0,$m,1)) }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold text-dark">Year <span class="text-danger">*</span></label>
                            <input type="number" name="year" class="form-control" value="{{ now()->year }}" required min="2020" max="{{ now()->year + 2 }}">
                        </div>
                        
                        <div class="col-12">
                            <div class="alert alert-info border-0 p-3 mb-0 d-flex gap-2.5" style="border-radius: 10px; background-color: var(--smarthr-primary-light);">
                                <i class="bi bi-info-circle-fill text-indigo fs-5"></i>
                                <div style="font-size: 11.5px; line-height: 1.45; color: var(--smarthr-text);">
                                    Generating the payroll will extract active employee contracts, compile attendance reports, deduct leave/lateness intervals, and map compensation structures automatically.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light bg-opacity-20 p-3">
                    <button type="button" class="btn btn-smarthr-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-smarthr shadow-sm"><i class="bi bi-play-fill me-1"></i>Generate Cycle</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function lockPayroll(uuid) {
    const $statusCell = $(`#status-cell-${uuid}`);
    const $actionsCell = $(`#actions-cell-${uuid}`);

    if (confirm('Are you sure you want to lock this payroll period? This action freezes all calculations, outputs printable payslips, and CANNOT be undone.')) {
        // Cache original elements
        const originalStatus = $statusCell.html();
        const originalActions = $actionsCell.html();

        // Inject dynamic loading spinner
        $statusCell.html(`
            <div class="d-flex align-items-center gap-1.5 text-dark">
                <div class="spinner-border spinner-border-sm" role="status" style="width: 14px; height: 14px; border-width: 2px;"></div>
                <span style="font-size: 11.5px; font-weight: 500;">Locking cycle...</span>
            </div>
        `);
        $actionsCell.empty();

        $.ajax({
            url: `/payroll/${uuid}/lock`,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                if (res.success) {
                    showToast(res.message, 'success');
                    
                    // Update layout elements to match locked state
                    $statusCell.html(`
                        <span class="badge bg-dark text-white border px-2.5 py-1.5 border-dark fade-in" style="border-radius: 6px; font-size: 11.5px; font-weight: 600; letter-spacing: 0.3px;">
                            Locked
                        </span>
                    `);
                    
                    $actionsCell.html(`
                        <a href="/payroll/${uuid}" class="btn btn-sm btn-smarthr-outline fade-in" style="border-radius: 8px;">
                            <i class="bi bi-eye me-1"></i>View Details
                        </a>
                    `);
                } else {
                    showToast(res.message || 'Something went wrong', 'danger');
                    $statusCell.html(originalStatus);
                    $actionsCell.html(originalActions);
                }
            },
            error: function(err) {
                const errMsg = err.responseJSON ? err.responseJSON.message : 'Error locking payroll period';
                showToast(errMsg, 'danger');
                $statusCell.html(originalStatus);
                $actionsCell.html(originalActions);
            }
        });
    }
}
</script>
@endpush


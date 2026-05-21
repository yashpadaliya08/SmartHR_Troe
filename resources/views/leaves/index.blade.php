@extends('layouts.app')

@section('title', 'Leave Requests')

@section('content')
@php
    $totalCount = \App\Models\LeaveRequest::count();
    $pendingCount = \App\Models\LeaveRequest::where('status', \App\Enums\LeaveStatus::PENDING)->count();
    $approvedCount = \App\Models\LeaveRequest::where('status', \App\Enums\LeaveStatus::APPROVED)->count();
    $rejectedCount = \App\Models\LeaveRequest::where('status', \App\Enums\LeaveStatus::REJECTED)->count();
@endphp

<div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
    <div>
        <h1 class="h2 display-font mb-1">Leave Requests</h1>
        <div class="breadcrumb-custom">
            <i class="bi bi-house-door"></i>
            <span>/</span>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
            <span class="text-muted">Leaves</span>
        </div>
    </div>
    <div>
        <a href="{{ route('leaves.create') }}" class="btn btn-smarthr shadow-sm">
            <i class="bi bi-plus-lg me-1.5"></i>Apply Leave
        </a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon info" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-calendar3"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Total Requests</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 20px;" id="stat-total">{{ $totalCount }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon warning" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Pending</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 20px;" id="stat-pending">{{ $pendingCount }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon success" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-check-circle"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Approved</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 20px;" id="stat-approved">{{ $approvedCount }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon danger" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                <i class="bi bi-x-circle"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Rejected</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 20px;" id="stat-rejected">{{ $rejectedCount }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Filters Bar -->
<div class="smarthr-card border-light shadow-sm p-3 mb-4">
    <form action="{{ route('leaves.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-12 col-md-4">
            <div class="position-relative">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search employee..." value="{{ request('search') }}" style="padding-left: 32px;">
                <i class="bi bi-search position-absolute text-muted" style="left: 10px; top: 50%; transform: translateY(-50%); font-size: 13px;"></i>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <select name="leave_type_id" class="form-select form-select-sm">
                <option value="">All Leave Types</option>
                @foreach($leaveTypes as $lt)
                    <option value="{{ $lt->id }}" {{ request('leave_type_id') == $lt->id ? 'selected' : '' }}>{{ $lt->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                @foreach(\App\Enums\LeaveStatus::cases() as $st)
                    <option value="{{ $st->value }}" {{ request('status') == $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-smarthr w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
            @if(request()->anyFilled(['search', 'leave_type_id', 'status']))
                <a href="{{ route('leaves.index') }}" class="btn btn-sm btn-smarthr-outline w-100" title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
            @endif
        </div>
    </form>
</div>

<!-- Leaves Table Container -->
<div class="smarthr-card border-light shadow-sm fade-in">
    <div class="table-container">
        <div class="table-responsive">
            <table class="table align-middle" id="leavesTable">
                <thead>
                    <tr>
                        <th>Employee Details</th>
                        <th>Leave Type</th>
                        <th>Duration</th>
                        <th>Total Days</th>
                        <th>Reason</th>
                        <th>Attachment</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $leave)
                    <tr id="leave-row-{{ $leave->uuid }}">
                        <td>
                            <div class="d-flex align-items-center gap-2.5">
                                @php
                                    $nameParts = explode(' ', $leave->employee->full_name);
                                    $initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
                                    $bgColors = ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899'];
                                    $bgColor = $bgColors[abs(crc32($leave->employee->uuid ?? $leave->employee->id)) % count($bgColors)];
                                @endphp
                                <div class="d-none d-sm-flex align-items-center justify-content-center text-white fw-bold shadow-sm" 
                                     style="width: 38px; height: 38px; border-radius: 50%; font-size: 13px; background-color: {{ $bgColor }}; flex-shrink: 0;">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark" style="font-size: 13.5px;">{{ $leave->employee->full_name }}</div>
                                    <div style="font-size: 11px;" class="text-muted"><i class="bi bi-hash"></i>{{ $leave->employee->employee_code }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="border-radius: 6px; font-weight: 500;">
                                {{ $leave->leaveType->name }} ({{ $leave->leaveType->code }})
                            </span>
                        </td>
                        <td>
                            <div class="text-dark" style="font-size: 12.5px;">
                                <i class="bi bi-calendar-event me-1 text-muted"></i>{{ $leave->start_date->format('d M Y') }}
                            </div>
                            <div class="text-muted" style="font-size: 11px;">
                                <i class="bi bi-arrow-right me-1"></i>{{ $leave->end_date->format('d M Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $leave->total_days }} {{ Str::plural('day', (float)$leave->total_days) }}</div>
                            @if($leave->is_half_day)
                                <span class="badge bg-secondary-subtle text-secondary" style="font-size: 9px; font-weight: 600; text-transform: uppercase;">Half Day</span>
                            @endif
                        </td>
                        <td>
                            <div class="text-muted" style="font-size: 12.5px; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" 
                                 data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $leave->reason }}">
                                {{ $leave->reason }}
                            </div>
                        </td>
                        <td>
                            @if($leave->attachment)
                                <a href="{{ asset('storage/' . $leave->attachment) }}" target="_blank" class="btn btn-sm btn-smarthr-outline px-2 py-1" style="border-radius: 6px;" title="View Attachment">
                                    <i class="bi bi-paperclip me-1"></i>File
                                </a>
                            @else
                                <span class="text-muted" style="font-size: 12px;">—</span>
                            @endif
                        </td>
                        <td id="status-cell-{{ $leave->uuid }}">
                            <span class="badge bg-{{ $leave->status->color() }}-subtle text-{{ $leave->status->color() }} border border-{{ $leave->status->color() }}-subtle px-2 py-1" style="border-radius: 6px; font-size: 12px; font-weight: 600; letter-spacing: 0.3px;">
                                {{ $leave->status->label() }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1.5 align-items-center" id="actions-cell-{{ $leave->uuid }}">
                                @if($leave->status === \App\Enums\LeaveStatus::PENDING)
                                    <button class="btn btn-sm btn-success shadow-sm btn-approve" style="border-radius: 8px; width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;" 
                                            onclick="approveLeave('{{ $leave->uuid }}')" title="Approve Request">
                                        <i class="bi bi-check-lg" style="font-size: 16px;"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger shadow-sm btn-reject" style="border-radius: 8px; width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;" 
                                            onclick="rejectLeave('{{ $leave->uuid }}')" title="Reject Request">
                                        <i class="bi bi-x-lg" style="font-size: 16px;"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="text-muted mb-3"><i class="bi bi-calendar2-x" style="font-size: 40px; opacity: 0.6;"></i></div>
                            <h6 class="fw-semibold text-secondary">No leave requests found</h6>
                            <p class="text-muted small mb-0">Apply for a leave or try adjusting your search filters.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($leaves->hasPages())
    <div class="p-3 border-top d-flex justify-content-between align-items-center">
        <div class="text-muted small">
            Showing {{ $leaves->firstItem() }} to {{ $leaves->lastItem() }} of {{ $leaves->total() }} entries
        </div>
        <div>
            {{ $leaves->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

function approveLeave(uuid) {
    const $row = $(`#leave-row-${uuid}`);
    const $statusCell = $(`#status-cell-${uuid}`);
    const $actionsCell = $(`#actions-cell-${uuid}`);

    // Create a confirmation modal dynamic elements or use bootstrap's toast/confirm
    if (confirm('Are you sure you want to approve this leave request?')) {
        // Cache original content in case of error
        const originalStatus = $statusCell.html();
        const originalActions = $actionsCell.html();

        // Inject loader spinner instantly
        $statusCell.html(`
            <div class="d-flex align-items-center gap-1.5 text-primary">
                <div class="spinner-border spinner-border-sm" role="status" style="width: 14px; height: 14px; border-width: 2px;"></div>
                <span style="font-size: 12px; font-weight: 500;">Approving...</span>
            </div>
        `);
        $actionsCell.empty();

        $.ajax({
            url: `/leaves/${uuid}/approve`,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                if (res.success) {
                    showToast(res.message, 'success');
                    
                    // Smoothly transition badge state without reload
                    $statusCell.html(`
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fade-in" style="border-radius: 6px; font-size: 12px; font-weight: 600; letter-spacing: 0.3px;">
                            Approved
                        </span>
                    `);
                    $actionsCell.empty(); // Remove action buttons permanently since it's approved

                    // Dynamically update header statistics
                    const pendingVal = parseInt($('#stat-pending').text());
                    const approvedVal = parseInt($('#stat-approved').text());
                    if (pendingVal > 0) $('#stat-pending').text(pendingVal - 1);
                    $('#stat-approved').text(approvedVal + 1);
                } else {
                    showToast(res.message || 'Something went wrong', 'danger');
                    $statusCell.html(originalStatus);
                    $actionsCell.html(originalActions);
                }
            },
            error: function(err) {
                const errMsg = err.responseJSON ? err.responseJSON.message : 'Error approving leave request';
                showToast(errMsg, 'danger');
                $statusCell.html(originalStatus);
                $actionsCell.html(originalActions);
            }
        });
    }
}

function rejectLeave(uuid) {
    const $row = $(`#leave-row-${uuid}`);
    const $statusCell = $(`#status-cell-${uuid}`);
    const $actionsCell = $(`#actions-cell-${uuid}`);

    const reason = prompt('Please specify a rejection reason:');
    if (reason === null) return; // User cancelled prompt

    if (!reason.trim()) {
        showToast('Rejection reason is required', 'warning');
        return;
    }

    // Cache original content
    const originalStatus = $statusCell.html();
    const originalActions = $actionsCell.html();

    // Inject loader spinner instantly
    $statusCell.html(`
        <div class="d-flex align-items-center gap-1.5 text-danger">
            <div class="spinner-border spinner-border-sm" role="status" style="width: 14px; height: 14px; border-width: 2px;"></div>
            <span style="font-size: 12px; font-weight: 500;">Rejecting...</span>
        </div>
    `);
    $actionsCell.empty();

    $.ajax({
        url: `/leaves/${uuid}/reject`,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            rejection_reason: reason
        },
        success: function(res) {
            if (res.success) {
                showToast(res.message, 'warning');

                // Smoothly transition badge state
                $statusCell.html(`
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fade-in" style="border-radius: 6px; font-size: 12px; font-weight: 600; letter-spacing: 0.3px;">
                        Rejected
                    </span>
                `);
                $actionsCell.empty(); // Remove action buttons permanently

                // Dynamically update header statistics
                const pendingVal = parseInt($('#stat-pending').text());
                const rejectedVal = parseInt($('#stat-rejected').text());
                if (pendingVal > 0) $('#stat-pending').text(pendingVal - 1);
                $('#stat-rejected').text(rejectedVal + 1);
            } else {
                showToast(res.message || 'Something went wrong', 'danger');
                $statusCell.html(originalStatus);
                $actionsCell.html(originalActions);
            }
        },
        error: function(err) {
            const errMsg = err.responseJSON ? err.responseJSON.message : 'Error rejecting leave request';
            showToast(errMsg, 'danger');
            $statusCell.html(originalStatus);
            $actionsCell.html(originalActions);
        }
    });
}
</script>
@endpush


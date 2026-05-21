@extends('layouts.app')

@section('title', 'Apply Leave')

@section('content')
<div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
    <div>
        <h1 class="h2 display-font mb-1">Apply for Leave</h1>
        <div class="breadcrumb-custom">
            <i class="bi bi-house-door"></i>
            <span>/</span>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
            <a href="{{ route('leaves.index') }}">Leaves</a>
            <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
            <span class="text-muted">Apply</span>
        </div>
    </div>
    <div>
        <a href="{{ route('leaves.index') }}" class="btn btn-smarthr-outline">
            <i class="bi bi-arrow-left me-1.5"></i>Back to Directory
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Form -->
    <div class="col-lg-8">
        <div class="smarthr-card border-light shadow-sm">
            <div class="p-4 border-bottom bg-light bg-opacity-40">
                <h5 class="fw-bold mb-1 text-dark"><i class="bi bi-send-plus-fill text-indigo me-2"></i>Leave Request Form</h5>
                <p class="text-muted small mb-0">Submit your application details below. The HR department and your supervisor will review it shortly.</p>
            </div>
            
            <div class="p-4">
                <form action="{{ route('leaves.store') }}" method="POST" enctype="multipart/form-data" id="leaveApplicationForm">
                    @csrf
                    
                    @if(auth()->user()->employee)
                        <input type="hidden" name="employee_id" value="{{ auth()->user()->employee->id }}">
                    @else
                        <div class="alert alert-warning d-flex align-items-center gap-2 mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div>
                                You must be associated with an Employee profile to apply for leave.
                            </div>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Leave Type <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <select name="leave_type_id" class="form-select @error('leave_type_id') is-invalid @enderror" required id="leaveTypeId">
                                    <option value="">Select Type</option>
                                    @foreach($leaveTypes as $lt)
                                        <option value="{{ $lt->id }}" {{ old('leave_type_id') == $lt->id ? 'selected' : '' }}>
                                            {{ $lt->name }} ({{ $lt->code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('leave_type_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-check mt-md-4 pt-md-2">
                                <input type="checkbox" name="is_half_day" class="form-check-input" id="halfDay" value="1" {{ old('is_half_day') ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold text-dark" for="halfDay">
                                    Apply as Half Day
                                </label>
                                <div class="text-muted" style="font-size: 11px;">Reduces total duration calculation by 50%</div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">From Date <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" id="startDate" required value="{{ old('start_date') }}">
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">To Date <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" id="endDate" required value="{{ old('end_date') }}">
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Total Days</label>
                            <div class="position-relative">
                                <input type="number" name="total_days" class="form-control bg-light fw-bold text-indigo" id="totalDays" step="0.5" readonly value="{{ old('total_days', 0) }}" style="padding-right: 36px;">
                                <div id="calcSpinner" class="spinner-border spinner-border-sm text-indigo position-absolute d-none" role="status" style="right: 12px; top: 50%; transform: translateY(-50%);"></div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark">Reason / Description <span class="text-danger">*</span></label>
                            <textarea name="reason" class="form-control @error('reason') is-invalid @enderror" rows="3" placeholder="Provide detailed reason for leave request..." required>{{ old('reason') }}</textarea>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark">Attachment <span class="text-muted" style="font-size: 11.5px;">(Optional — Medical certificate, flight itinerary, etc.)</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-paperclip text-muted"></i></span>
                                <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror">
                            </div>
                            @error('attachment')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex gap-2.5">
                        <button type="submit" class="btn btn-smarthr shadow-sm px-4">
                            <i class="bi bi-send me-1.5"></i>Submit Request
                        </button>
                        <a href="{{ route('leaves.index') }}" class="btn btn-smarthr-outline px-3">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Right Column: Balances -->
    <div class="col-lg-4">
        <div class="smarthr-card border-light shadow-sm mb-4">
            <div class="p-3.5 border-bottom bg-light bg-opacity-40">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-card-checklist text-indigo me-2"></i>Your Leave Balances</h6>
            </div>
            <div class="p-3.5">
                @if($balances->count() > 0)
                    <div class="d-flex flex-column gap-3.5">
                        @foreach($balances as $bal)
                            @php
                                $entitled = (float)($bal->entitled + $bal->carry_forward + $bal->adjustment);
                                $taken = (float)$bal->taken;
                                $rem = (float)$bal->balance;
                                $percent = $entitled > 0 ? max(0, min(100, round(($rem / $entitled) * 100))) : 0;
                                
                                // Dynamic HSL classes based on remaining ratio
                                $themeColor = 'primary';
                                if ($percent < 25) $themeColor = 'danger';
                                elseif ($percent < 60) $themeColor = 'warning';
                                else $themeColor = 'success';
                            @endphp
                            
                            <div class="p-3 border rounded shadow-sm bg-white" style="border-color: var(--smarthr-border) !important;">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $bal->leaveType->name }}</div>
                                        <span class="badge bg-light text-muted border" style="font-size: 10px; font-weight: 500;">
                                            Code: {{ $bal->leaveType->code }}
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <span class="h5 fw-bold text-{{ $themeColor }} mb-0 d-block">{{ $rem }}</span>
                                        <small class="text-muted" style="font-size: 10.5px;">Days Left</small>
                                    </div>
                                </div>
                                
                                <div class="progress mb-2" style="height: 6px; border-radius: 10px;">
                                    <div class="progress-bar bg-{{ $themeColor }}" role="progressbar" 
                                         style="width: {{ $percent }}%; border-radius: 10px;" 
                                         aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                
                                <div class="d-flex justify-content-between text-muted" style="font-size: 11px;">
                                    <span>Taken: <strong class="text-dark">{{ $taken }}</strong></span>
                                    <span>Entitled: <strong class="text-dark">{{ $entitled }}</strong></span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <div class="text-muted mb-2"><i class="bi bi-wallet2" style="font-size: 32px; opacity: 0.5;"></i></div>
                        <p class="text-muted small mb-0">No active leave balances found for your profile in the current fiscal cycle.</p>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Guidelines Card -->
        <div class="smarthr-card border-light shadow-sm bg-indigo bg-opacity-10" style="border-color: rgba(79, 70, 229, 0.15) !important;">
            <div class="p-3.5">
                <h6 class="fw-bold mb-2 text-indigo d-flex align-items-center gap-2" style="font-size: 13.5px;">
                    <i class="bi bi-info-circle-fill"></i>
                    Application Guidelines
                </h6>
                <ul class="text-muted mb-0 ps-3 small d-flex flex-column gap-2" style="font-size: 11.5px; line-height: 1.45;">
                    <li>Ensure you have sufficient balance before requesting leave. Paid leaves beyond entitlement will default to LOP.</li>
                    <li>Always attach supporting documentation for Medical Leave requests extending beyond two (2) business days.</li>
                    <li>Half-day selections are split into standard Morning (First Half) and Afternoon (Second Half) intervals.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Interactive Duration Calculator trigger
    $('#startDate, #endDate, #halfDay').on('change', function() {
        calculateLeaveDays();
    });
});

function calculateLeaveDays() {
    const start = $('#startDate').val();
    const end = $('#endDate').val();
    const halfDay = $('#halfDay').is(':checked');
    const $spinner = $('#calcSpinner');
    const $totalDaysInput = $('#totalDays');

    if (start && end) {
        // Validation check: end date cannot be prior to start date
        if (new Date(end) < new Date(start)) {
            showToast('To Date cannot be prior to From Date', 'warning');
            $totalDaysInput.val(0);
            return;
        }

        // Show spinner inside the duration field
        $spinner.removeClass('d-none');

        $.ajax({
            url: '{{ route("leaves.calculate-days") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                start_date: start,
                end_date: end,
                is_half_day: halfDay ? 1 : 0
            },
            success: function(res) {
                $spinner.addClass('d-none');
                if (res.success) {
                    $totalDaysInput.val(res.days);
                } else {
                    $totalDaysInput.val(0);
                    showToast(res.message || 'Error calculating days', 'danger');
                }
            },
            error: function(err) {
                $spinner.addClass('d-none');
                $totalDaysInput.val(0);
                const errMsg = err.responseJSON ? err.responseJSON.message : 'Error calculating duration';
                showToast(errMsg, 'danger');
            }
        });
    }
}
</script>
@endpush


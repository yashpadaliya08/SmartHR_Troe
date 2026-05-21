@extends('layouts.app')

@section('title', 'Shift Management — SmartHR')

@section('content')
<div class="container-fluid py-4 fade-in">
    <!-- Page Header -->
    <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h2 display-font mb-1 text-dark">Shift Management</h1>
            <div class="breadcrumb-custom text-muted" style="font-size: 13px;">
                <i class="bi bi-house-door"></i>
                <span>/</span>
                <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a>
                <span class="mx-1">/</span>
                <span class="text-dark fw-medium">Shifts</span>
            </div>
        </div>
        
        @can('manage-shifts')
            <button type="button" class="btn btn-smarthr shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#createShiftModal">
                <i class="bi bi-plus-lg me-1"></i>+ Create Shift
            </button>
        @endcan
    </div>

    <!-- Shifts Cards Grid -->
    <h5 class="fw-bold text-dark mb-3 display-font"><i class="bi bi-grid me-2 text-indigo"></i>Shift Profiles</h5>
    
    @if($shifts->isEmpty())
        <div class="empty-state text-center py-5 bg-white border rounded-lg shadow-sm mb-5" style="border-radius: var(--smarthr-radius-lg); border-color: var(--smarthr-border);">
            <div class="empty-state-icon mb-3" style="font-size: 48px; color: var(--smarthr-text-muted);">
                <i class="bi bi-alarm"></i>
            </div>
            <h4 class="fw-bold text-dark">No Shifts Created Yet</h4>
            <p class="text-muted mb-4">Set up day, night, or flexible shift patterns to assign to employees.</p>
            @can('manage-shifts')
                <button type="button" class="btn btn-smarthr btn-sm" data-bs-toggle="modal" data-bs-target="#createShiftModal">
                    Create First Shift
                </button>
            @endcan
        </div>
    @else
        <div class="row g-4 mb-5">
            @foreach($shifts as $shift)
                @php
                    $isFlex = $shift->start_time === '00:00:00' && $shift->end_time === '00:00:00';
                    
                    // Card border mapping
                    $cardBorder = '';
                    if ($isFlex) {
                        $cardBorder = 'border-start border-warning border-4';
                    } elseif ($shift->is_night_shift) {
                        $cardBorder = 'border-start border-indigo border-4';
                    } else {
                        $cardBorder = 'border-start border-success border-4';
                    }
                @php
                <div class="col-md-6 col-lg-4">
                    <div class="smarthr-card p-4 {{ $cardBorder }} bg-white h-100 position-relative d-flex flex-column justify-content-between shadow-sm">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="fw-extrabold text-dark mb-0 display-font" style="font-size: 17px;">{{ $shift->name }}</h5>
                                <span class="badge bg-light text-muted border py-1" style="font-size: 10px; font-weight: 500;">
                                    {{ $shift->code }}
                                </span>
                            </div>
                            
                            <!-- Timings with Clock Icons -->
                            <div class="d-flex align-items-center gap-2 mb-3 mt-2">
                                <i class="bi bi-clock-fill text-indigo" style="font-size: 16px;"></i>
                                <span class="fw-semibold text-dark" style="font-size: 14.5px;">
                                    @if($isFlex)
                                        Flexible Hours
                                    @else
                                        {{ \Carbon\Carbon::parse($shift->start_time)->format('h:i A') }} 
                                        <span class="text-muted mx-1">→</span> 
                                        {{ \Carbon\Carbon::parse($shift->end_time)->format('h:i A') }}
                                    @endif
                                </span>
                            </div>

                            <!-- Badges -->
                            <div class="d-flex flex-wrap gap-1.5 mb-4">
                                @if($shift->grace_period > 0)
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info-subtle py-1.5 px-2.5 rounded-pill" style="font-size: 10px; font-weight: 600;">
                                        ⏱️ {{ $shift->grace_period }} min grace
                                    </span>
                                @endif
                                @if($shift->is_night_shift)
                                    <span class="badge bg-indigo bg-opacity-10 text-indigo border border-indigo-subtle py-1.5 px-2.5 rounded-pill" style="font-size: 10px; font-weight: 600;">
                                        🌙 Night Shift
                                    </span>
                                @endif
                                @if($isFlex)
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle py-1.5 px-2.5 rounded-pill" style="font-size: 10px; font-weight: 600;">
                                        ⚡ Flexible
                                    </span>
                                @endif
                                <span class="badge bg-light text-dark border py-1.5 px-2.5 rounded-pill" style="font-size: 10px; font-weight: 600;">
                                    👥 {{ $shift->employees_count ?? 0 }} Assigned
                                </span>
                            </div>
                        </div>

                        <!-- Card Footer actions -->
                        <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-auto">
                            <span class="text-muted small" style="font-size: 11px;">Break: {{ $shift->break_duration }} min</span>
                            
                            @can('manage-shifts')
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-link text-indigo p-0" 
                                            onclick="editShift('{{ $shift->uuid }}', '{{ $shift->name }}', '{{ $shift->start_time }}', '{{ $shift->end_time }}', {{ $shift->grace_period }}, {{ $shift->break_duration }}, {{ $shift->is_night_shift ? 1 : 0 }}, {{ $isFlex ? 1 : 0 }})">
                                        ✏️ Edit
                                    </button>
                                    <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="deleteShift('{{ $shift->uuid }}')">
                                        🗑️ Delete
                                    </button>
                                </div>
                            @endcan
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Employee Shift Assignment Table -->
    <div class="smarthr-card p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1 display-font"><i class="bi bi-people me-2 text-indigo"></i>Employee Shift Assignments</h5>
                <p class="text-muted small mb-0">Assign and reassign daily timetables to active employees.</p>
            </div>
            
            <!-- Department Filter -->
            <form method="GET" action="{{ route('shifts.index') }}" class="d-flex align-items-center gap-2">
                <select name="department_id" onchange="this.form.submit()" class="form-select form-select-sm shadow-sm" style="border-radius: 8px; min-width: 180px;">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" @if(request('department_id') == $dept->id) selected @endif>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="table-container">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Employee</th>
                        <th>Department</th>
                        <th>Current Shift</th>
                        <th>Timings</th>
                        <th>Assigned Since</th>
                        @can('manage-shifts')
                            <th class="text-end pe-4">Action</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                        @php
                            $currShift = $emp->currentShift;
                            $shiftName = $currShift ? $currShift->shift->name : 'No Shift';
                            $shiftTimings = '—';
                            if ($currShift) {
                                $s = $currShift->shift;
                                if ($s->start_time === '00:00:00' && $s->end_time === '00:00:00') {
                                    $shiftTimings = 'Flexible Hours';
                                } else {
                                    $shiftTimings = \Carbon\Carbon::parse($s->start_time)->format('h:i A') . ' - ' . \Carbon\Carbon::parse($s->end_time)->format('h:i A');
                                }
                            }
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2.5">
                                    <div class="d-flex align-items-center justify-content-center bg-indigo bg-opacity-10 text-indigo rounded-circle fw-bold" style="width: 32px; height: 32px; font-size: 12px;">
                                        {{ substr($emp->first_name, 0, 1) }}{{ substr($emp->last_name, 0, 1) }}
                                    </div>
                                    <div>
                                        <strong class="text-dark d-block">{{ $emp->full_name }}</strong>
                                        <span class="text-muted small font-monospace">{{ $emp->employee_code }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $emp->department?->name ?? '—' }}</td>
                            <td>
                                <span class="badge py-1.5 px-2.5 rounded-pill fw-semibold 
                                    @if($currShift) bg-success bg-opacity-10 text-success border border-success-subtle
                                    @else bg-danger bg-opacity-10 text-danger border border-danger-subtle @endif">
                                    {{ $shiftName }}
                                </span>
                            </td>
                            <td class="font-monospace text-dark">{{ $shiftTimings }}</td>
                            <td>{{ $currShift ? $currShift->start_date->format('d M, Y') : '—' }}</td>
                            @can('manage-shifts')
                                <td class="text-end pe-4">
                                    <button type="button" class="btn btn-sm btn-smarthr-outline" 
                                            onclick="openAssignModal('{{ $emp->uuid }}', '{{ $emp->full_name }}', '{{ $currShift ? $currShift->shift->uuid : '' }}')">
                                        🔄 Reassign
                                    </button>
                                </td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No employees found matching filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Shift Modal (Create / Edit) -->
@can('manage-shifts')
<div class="modal fade" id="createShiftModal" tabindex="-1" aria-labelledby="createShiftModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-header border-bottom py-3 px-4">
                <h5 class="modal-title fw-bold text-dark display-font" id="createShiftModalLabel">
                    <i class="bi bi-alarm-fill text-indigo me-2"></i>Create Shift Profile
                </h5>
                <button type="button" class="btn-close" data-bs-close="modal" aria-label="Close"></button>
            </div>
            
            <form id="shiftForm">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="shiftName" class="form-label">Shift Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="shiftName" class="form-control" placeholder="e.g. Regular Day Shift" required style="border-radius: 10px;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="shiftCode" class="form-label">Shift Code <span class="text-muted">(Optional)</span></label>
                        <input type="text" name="code" id="shiftCode" class="form-control" placeholder="e.g. SHIFT-DAY" style="border-radius: 10px;">
                    </div>

                    <!-- Custom Switches -->
                    <div class="row mb-3 g-2">
                        <div class="col-6">
                            <div class="border rounded p-3 text-center bg-light bg-opacity-25">
                                <label class="form-label d-block mb-2">Is Flexible?</label>
                                <label class="switch">
                                    <input type="checkbox" name="is_flexible" id="isFlexible" value="1">
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3 text-center bg-light bg-opacity-25">
                                <label class="form-label d-block mb-2">Is Night Shift?</label>
                                <label class="switch">
                                    <input type="checkbox" name="is_night_shift" id="isNightShift" value="1">
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Timings (hides if flexible is toggled) -->
                    <div id="timingsContainer" class="row mb-3">
                        <div class="col-6">
                            <label for="startTime" class="form-label">Start Time <span class="text-danger">*</span></label>
                            <input type="time" name="start_time" id="startTime" class="form-control" style="border-radius: 10px;">
                        </div>
                        <div class="col-6">
                            <label for="endTime" class="form-label">End Time <span class="text-danger">*</span></label>
                            <input type="time" name="end_time" id="endTime" class="form-control" style="border-radius: 10px;">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <label for="gracePeriod" class="form-label">Grace Period <span class="text-muted">(Minutes)</span></label>
                            <input type="number" name="grace_period" id="gracePeriod" value="15" class="form-control" min="0" style="border-radius: 10px;">
                        </div>
                        <div class="col-6">
                            <label for="breakDuration" class="form-label">Break Duration <span class="text-muted">(Minutes)</span></label>
                            <input type="number" name="break_duration" id="breakDuration" value="60" class="form-control" min="0" style="border-radius: 10px;">
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-top py-3 px-4 bg-light bg-opacity-50" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                    <button type="button" class="btn btn-outline-secondary px-3" data-bs-close="modal" style="border-radius: 8px;">Cancel</button>
                    <button type="submit" class="btn btn-smarthr px-4" style="border-radius: 8px;">Save Shift</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Assign Shift Modal -->
<div class="modal fade" id="assignShiftModal" tabindex="-1" aria-labelledby="assignShiftModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-header border-bottom py-3 px-4">
                <h5 class="modal-title fw-bold text-dark display-font" id="assignShiftModalLabel">
                    <i class="bi bi-people-fill text-indigo me-2"></i>Assign Shift
                </h5>
                <button type="button" class="btn-close" data-bs-close="modal" aria-label="Close"></button>
            </div>
            
            <form id="assignShiftForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3 bg-light p-3 rounded border border-light">
                        <span class="text-muted small">Employee:</span>
                        <strong class="d-block text-dark mt-0.5" id="assignEmployeeName" style="font-size: 15px;">Employee Name</strong>
                    </div>

                    <div class="mb-3">
                        <label for="assignShiftSelect" class="form-label">Select Shift <span class="text-danger">*</span></label>
                        <select name="shift_uuid" id="assignShiftSelect" class="form-select" required style="border-radius: 10px;">
                            <option value="">Select an active shift</option>
                            @foreach($activeShifts as $as)
                                <option value="{{ $as->uuid }}">{{ $as->name }} (@if($as->start_time === '00:00:00') Flexible @else {{ \Carbon\Carbon::parse($as->start_time)->format('h:i A') }} @endif)</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="assignStartDate" class="form-label">Effective From Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" id="assignStartDate" value="{{ now()->toDateString() }}" class="form-control" required style="border-radius: 10px;">
                    </div>
                </div>
                
                <div class="modal-footer border-top py-3 px-4 bg-light bg-opacity-50" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                    <button type="button" class="btn btn-outline-secondary px-3" data-bs-close="modal" style="border-radius: 8px;">Cancel</button>
                    <button type="submit" class="btn btn-smarthr px-4" style="border-radius: 8px;">Assign Shift</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan

<style>
/* CSS Switch styling to achieve the required premium toggle appearance */
.switch {
  position: relative;
  display: inline-block;
  width: 48px;
  height: 24px;
}
.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}
.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #cbd5e1;
  transition: .3s;
  border-radius: 24px;
}
.slider:before {
  position: absolute;
  content: "";
  height: 16px;
  width: 16px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  transition: .3s;
  border-radius: 50%;
}
input:checked + .slider {
  background-color: var(--smarthr-primary);
}
input:checked + .slider:before {
  transform: translateX(24px);
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const isFlexible = document.getElementById('isFlexible');
    const timingsContainer = document.getElementById('timingsContainer');
    const startTime = document.getElementById('startTime');
    const endTime = document.getElementById('endTime');
    
    // Toggle timings display on flexible switch change
    if (isFlexible) {
        isFlexible.addEventListener('change', function() {
            if (this.checked) {
                timingsContainer.style.display = 'none';
                startTime.removeAttribute('required');
                endTime.removeAttribute('required');
            } else {
                timingsContainer.style.display = 'flex';
                startTime.setAttribute('required', '');
                endTime.setAttribute('required', '');
            }
        });
    }

    // Modal submit via AJAX
    const shiftForm = document.getElementById('shiftForm');
    if (shiftForm) {
        shiftForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const method = document.getElementById('formMethod').value;
            const uuid = shiftForm.dataset.uuid;
            const url = method === 'PUT' ? `/shifts/${uuid}` : "{{ route('shifts.store') }}";
            
            $.ajax({
                url: url,
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#createShiftModal').modal('hide');
                        showPremiumToast(response.message, 'success');
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else {
                        showPremiumToast(response.message, 'danger');
                    }
                },
                error: function(xhr) {
                    let msg = 'Failed to save shift details.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    showPremiumToast(msg, 'danger');
                }
            });
        });
    }

    // Assign form submit via AJAX
    const assignShiftForm = document.getElementById('assignShiftForm');
    if (assignShiftForm) {
        assignShiftForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const empUuid = assignShiftForm.dataset.employeeUuid;
            
            $.ajax({
                url: `/shifts/${empUuid}/assign`,
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#assignShiftModal').modal('hide');
                        showPremiumToast(response.message, 'success');
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else {
                        showPremiumToast(response.message, 'danger');
                    }
                },
                error: function(xhr) {
                    let msg = 'Failed to assign shift.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    showPremiumToast(msg, 'danger');
                }
            });
        });
    }
});

// Edit shift modal builder
function editShift(uuid, name, start, end, grace, breakDur, night, flex) {
    const modalLabel = document.getElementById('createShiftModalLabel');
    const formMethod = document.getElementById('formMethod');
    const shiftForm = document.getElementById('shiftForm');
    
    modalLabel.innerHTML = '<i class="bi bi-pencil-square text-indigo me-2"></i>Edit Shift Profile';
    formMethod.value = 'PUT';
    shiftForm.dataset.uuid = uuid;
    
    document.getElementById('shiftName').value = name;
    document.getElementById('shiftCode').value = ''; // Disable code edit to maintain DB uniqueness or fetch
    document.getElementById('shiftCode').setAttribute('disabled', 'true');
    
    document.getElementById('isFlexible').checked = flex === 1;
    document.getElementById('isNightShift').checked = night === 1;
    
    document.getElementById('startTime').value = flex === 1 ? '' : start;
    document.getElementById('endTime').value = flex === 1 ? '' : end;
    
    document.getElementById('gracePeriod').value = grace;
    document.getElementById('breakDuration').value = breakDur;
    
    const timingsContainer = document.getElementById('timingsContainer');
    if (flex === 1) {
        timingsContainer.style.display = 'none';
        document.getElementById('startTime').removeAttribute('required');
        document.getElementById('endTime').removeAttribute('required');
    } else {
        timingsContainer.style.display = 'flex';
        document.getElementById('startTime').setAttribute('required', '');
        document.getElementById('endTime').setAttribute('required', '');
    }
    
    $('#createShiftModal').modal('show');
}

// Reset shift modal back to post state on click create
$('#createShiftModal').on('show.bs.modal', function(e) {
    if (!e.relatedTarget) return; // ignore edit calls
    
    const modalLabel = document.getElementById('createShiftModalLabel');
    const formMethod = document.getElementById('formMethod');
    const shiftForm = document.getElementById('shiftForm');
    
    modalLabel.innerHTML = '<i class="bi bi-alarm-fill text-indigo me-2"></i>Create Shift Profile';
    formMethod.value = 'POST';
    shiftForm.dataset.uuid = '';
    shiftForm.reset();
    
    document.getElementById('shiftCode').removeAttribute('disabled');
    document.getElementById('timingsContainer').style.display = 'flex';
    document.getElementById('startTime').setAttribute('required', '');
    document.getElementById('endTime').setAttribute('required', '');
});

// Delete shift
function deleteShift(uuid) {
    if (confirm('Are you sure you want to delete this shift profile?')) {
        $.ajax({
            url: `/shifts/${uuid}`,
            method: "DELETE",
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.success) {
                    showPremiumToast(response.message, 'success');
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    showPremiumToast(response.message, 'danger');
                }
            },
            error: function(xhr) {
                let msg = 'Failed to delete shift.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                showPremiumToast(msg, 'danger');
            }
        });
    }
}

// Open assign modal function
function openAssignModal(empUuid, name, currentShiftUuid) {
    document.getElementById('assignEmployeeName').innerText = name;
    document.getElementById('assignShiftSelect').value = currentShiftUuid;
    document.getElementById('assignShiftForm').dataset.employeeUuid = empUuid;
    
    $('#assignShiftModal').modal('show');
}
</script>
@endsection

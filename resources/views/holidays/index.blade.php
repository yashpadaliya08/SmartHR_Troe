@extends('layouts.app')

@section('title', 'Holiday Calendar — SmartHR')

@section('content')
<div class="container-fluid py-4 fade-in">
    <!-- Page Header -->
    <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h2 display-font mb-1 text-dark">Holiday Calendar</h1>
            <div class="breadcrumb-custom text-muted" style="font-size: 13px;">
                <i class="bi bi-house-door"></i>
                <span>/</span>
                <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a>
                <span class="mx-1">/</span>
                <span class="text-dark fw-medium">Holidays</span>
            </div>
        </div>
        
        <div class="d-flex align-items-center gap-2">
            <!-- Year Selector Dropdown -->
            <form method="GET" action="{{ route('holidays.index') }}" class="d-flex align-items-center gap-2">
                <select name="year" onchange="this.form.submit()" class="form-select form-select-sm shadow-sm" style="border-radius: 8px; width: 110px;">
                    @foreach($years as $y)
                        <option value="{{ $y }}" @if($y === $year) selected @endif>{{ $y }}</option>
                    @endforeach
                </select>
            </form>

            @can('manage-holidays')
                <button type="button" class="btn btn-smarthr shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#addHolidayModal">
                    <i class="bi bi-plus-lg me-1"></i>+ Add Holiday
                </button>
            @endcan
        </div>
    </div>

    @if($holidays->isEmpty())
        <!-- Empty State -->
        <div class="empty-state text-center py-5 bg-white border rounded-lg shadow-sm" style="border-radius: var(--smarthr-radius-lg); border-color: var(--smarthr-border);">
            <div class="empty-state-icon mb-3" style="font-size: 48px; color: var(--smarthr-text-muted);">
                <i class="bi bi-calendar2-x"></i>
            </div>
            <h4 class="fw-bold text-dark">No Holidays Configured</h4>
            <p class="text-muted mb-4">There are no holidays configured for the year {{ $year }} yet.</p>
            @can('manage-holidays')
                <button type="button" class="btn btn-smarthr btn-sm" data-bs-toggle="modal" data-bs-target="#addHolidayModal">
                    Create First Holiday
                </button>
            @endcan
        </div>
    @else
        <!-- Two-column Layout -->
        <div class="row g-4">
            
            <!-- Left Column: 12-Month Calendar Grid -->
            <div class="col-lg-8 d-none d-md-block">
                <div class="smarthr-card p-4 h-100">
                    <h5 class="fw-bold text-dark mb-4 display-font"><i class="bi bi-grid-3x3 me-2 text-indigo"></i>{{ $year }} Calendar Grid</h5>
                    
                    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
                        @for($month = 1; $month <= 12; $month++)
                            @php
                                $firstDayOfMonth = \Carbon\Carbon::createFromDate($year, $month, 1);
                                $daysInMonth = $firstDayOfMonth->daysInMonth;
                                $startDayOfWeek = $firstDayOfMonth->dayOfWeek; // 0=Sunday, 1=Monday...
                                $monthName = $firstDayOfMonth->format('F');
                                
                                // Get holidays for this specific month
                                $monthHolidays = $holidays->filter(function($h) use ($month) {
                                    return $h->date->month === $month;
                                });
                            @endphp
                            
                            <!-- Month Card -->
                            <div class="col">
                                <div class="border rounded p-3 h-100 bg-white" style="border-color: #eeeff2 !important; transition: transform 0.2s;" onmouseenter="this.style.transform='translateY(-2px)'" onmouseleave="this.style.transform='translateY(0)'">
                                    <div class="fw-bold text-dark text-center pb-2 mb-2 border-bottom display-font" style="font-size: 14px; border-color: #eeeff2 !important;">
                                        {{ $monthName }}
                                    </div>
                                    
                                    <!-- Weekday Headers -->
                                    <div class="d-flex text-muted text-center fw-bold mb-1" style="font-size: 9px;">
                                        <div style="width: 14.28%;">S</div>
                                        <div style="width: 14.28%;">M</div>
                                        <div style="width: 14.28%;">T</div>
                                        <div style="width: 14.28%;">W</div>
                                        <div style="width: 14.28%;">T</div>
                                        <div style="width: 14.28%;">F</div>
                                        <div style="width: 14.28%;">S</div>
                                    </div>
                                    
                                    <!-- Days Grid -->
                                    <div class="d-flex flex-wrap text-center" style="font-size: 11px;">
                                        <!-- Blank offsets for start of month -->
                                        @for($i = 0; $i < $startDayOfWeek; $i++)
                                            <div style="width: 14.28%; height: 24px;" class="py-1"></div>
                                        @endfor
                                        
                                        <!-- Month Days -->
                                        @for($day = 1; $day <= $daysInMonth; $day++)
                                            @php
                                                $currentDate = \Carbon\Carbon::createFromDate($year, $month, $day);
                                                $dateStr = $currentDate->toDateString();
                                                $isToday = $currentDate->isToday();
                                                
                                                // Find if this day has a holiday
                                                $dayHoliday = $monthHolidays->first(function($h) use ($dateStr) {
                                                    return $h->date->toDateString() === $dateStr;
                                                });
                                                
                                                // Map standard DB values to UI indicators
                                                $dotClass = '';
                                                $tooltipText = '';
                                                if ($dayHoliday) {
                                                    $tooltipText = $dayHoliday->name . ' (' . ucfirst($dayHoliday->type) . ')';
                                                    $dotClass = match($dayHoliday->type) {
                                                        'public', 'national' => 'holiday-dot-national',
                                                        'optional' => 'holiday-dot-optional',
                                                        'company', 'restricted' => 'holiday-dot-restricted',
                                                        default => 'bg-secondary'
                                                    };
                                                }
                                            @endphp
                                            
                                            <div style="width: 14.28%; height: 24px;" class="py-0.5 position-relative">
                                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle 
                                                    @if($isToday) border border-indigo fw-bold text-indigo @endif 
                                                    @if($dayHoliday) fw-bold text-dark @endif" 
                                                    style="width: 20px; height: 20px; font-size: 10px; cursor: pointer;"
                                                    @if($dayHoliday) 
                                                        data-bs-toggle="tooltip" 
                                                        data-bs-placement="top" 
                                                        title="{{ $tooltipText }}" 
                                                    @endif>
                                                    {{ $day }}
                                                </span>
                                                @if($dayHoliday)
                                                    <span class="position-absolute bottom-0 start-50 translate-middle-x rounded-circle {{ $dotClass }}" 
                                                          style="width: 4px; height: 4px; margin-bottom: 1px;"></span>
                                                @endif
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
            
            <!-- Right Column: Scrollable list of holidays -->
            <div class="col-lg-4 col-md-12">
                <div class="smarthr-card p-4 h-100 d-flex flex-column">
                    <h5 class="fw-bold text-dark mb-3 display-font"><i class="bi bi-list-stars me-2 text-indigo"></i>Holidays Timeline</h5>
                    
                    <div class="overflow-auto pe-1" style="max-height: 600px;">
                        <div class="d-flex flex-column gap-3">
                            @foreach($holidays as $holiday)
                                @php
                                    // UI labels and borders
                                    $borderClass = '';
                                    $badgeClass = '';
                                    $uiType = '';
                                    
                                    switch($holiday->type) {
                                        case 'public':
                                        case 'national':
                                            $borderClass = 'border-start border-danger border-4';
                                            $badgeClass = 'bg-danger-subtle text-danger border border-danger-subtle';
                                            $uiType = 'National';
                                            break;
                                        case 'optional':
                                            $borderClass = 'border-start border-warning border-4';
                                            $badgeClass = 'bg-warning-subtle text-warning border border-warning-subtle';
                                            $uiType = 'Optional';
                                            break;
                                        case 'company':
                                        case 'restricted':
                                            $borderClass = 'border-start border-primary border-4';
                                            $badgeClass = 'bg-primary-subtle text-primary border border-primary-subtle';
                                            $uiType = 'Restricted';
                                            break;
                                        default:
                                            $borderClass = 'border-start border-secondary border-4';
                                            $badgeClass = 'bg-secondary-subtle text-secondary';
                                            $uiType = ucfirst($holiday->type);
                                            break;
                                    }
                                @endphp
                                
                                <div class="bg-light bg-opacity-25 p-3 rounded shadow-sm {{ $borderClass }} position-relative">
                                    <div class="d-flex justify-content-between align-items-start mb-1.5">
                                        <span class="badge py-1 px-2 fw-semibold" style="font-size: 9px; border-radius: 6px;">
                                            {{ $holiday->date->format('l') }}
                                        </span>
                                        <span class="badge {{ $badgeClass }} py-1 px-2 fw-bold" style="font-size: 9px; border-radius: 6px;">
                                            {{ $uiType }}
                                        </span>
                                    </div>
                                    
                                    <strong class="text-dark d-block mb-1" style="font-size: 14px;">{{ $holiday->name }}</strong>
                                    
                                    <div class="d-flex align-items-center gap-1.5 text-muted mb-2" style="font-size: 11.5px;">
                                        <i class="bi bi-calendar3 text-indigo"></i>
                                        <span>{{ $holiday->date->format('d M, Y') }}</span>
                                    </div>
                                    
                                    @if($holiday->description)
                                        <p class="text-muted small mb-0">{{ $holiday->description }}</p>
                                    @endif

                                    @can('manage-holidays')
                                        <button type="button" class="btn btn-link text-danger p-0 position-absolute bottom-0 end-0 me-3 mb-3 d-flex align-items-center gap-1"
                                                onclick="deleteHoliday('{{ $holiday->uuid }}')" style="font-size: 11px; text-decoration: none;">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    @endcan
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    @endif
</div>

<!-- Add Holiday Modal -->
@can('manage-holidays')
<div class="modal fade" id="addHolidayModal" tabindex="-1" aria-labelledby="addHolidayModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-header border-bottom py-3 px-4">
                <h5 class="modal-title fw-bold text-dark display-font" id="addHolidayModalLabel">
                    <i class="bi bi-calendar-plus text-indigo me-2"></i>Create New Holiday
                </h5>
                <button type="button" class="btn-close" data-bs-close="modal" aria-label="Close"></button>
            </div>
            
            <form id="addHolidayForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="holidayName" class="form-label">Holiday Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="holidayName" class="form-control" placeholder="e.g. Independence Day" required style="border-radius: 10px;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="holidayDate" class="form-label">Holiday Date <span class="text-danger">*</span></label>
                        <input type="date" name="date" id="holidayDate" class="form-control" required style="border-radius: 10px;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="holidayType" class="form-label">Holiday Type <span class="text-danger">*</span></label>
                        <select name="type" id="holidayType" class="form-select" required style="border-radius: 10px;">
                            <option value="national">National Holiday (Red)</option>
                            <option value="optional">Optional Holiday (Amber)</option>
                            <option value="restricted">Restricted Holiday (Blue)</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="holidayDesc" class="form-label">Description <span class="text-muted">(Optional)</span></label>
                        <textarea name="description" id="holidayDesc" rows="3" class="form-control" placeholder="Short detail about the holiday..." style="border-radius: 10px;"></textarea>
                    </div>
                </div>
                
                <div class="modal-footer border-top py-3 px-4 bg-light bg-opacity-50" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                    <button type="button" class="btn btn-outline-secondary px-3" data-bs-close="modal" style="border-radius: 8px;">Cancel</button>
                    <button type="submit" class="btn btn-smarthr px-4" style="border-radius: 8px;">Save Holiday</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan

<style>
/* Custom dots colors matching prompts requirements */
.holiday-dot-national {
    background-color: #ef4444; /* red */
}
.holiday-dot-optional {
    background-color: #f59e0b; /* amber */
}
.holiday-dot-restricted {
    background-color: #4f46e5; /* indigo/blue */
}

/* Border circle for today */
.border-indigo {
    border: 1.5px solid var(--smarthr-primary) !important;
}

/* Hover effects for timelines */
.border-start:hover {
    background-color: #f8fafc !important;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // Form Submission
    const addHolidayForm = document.getElementById('addHolidayForm');
    if (addHolidayForm) {
        addHolidayForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            $.ajax({
                url: "{{ route('holidays.store') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#addHolidayModal').modal('hide');
                        showPremiumToast(response.message, 'success');
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else {
                        showPremiumToast(response.message, 'danger');
                    }
                },
                error: function(xhr) {
                    let msg = 'An error occurred while saving the holiday.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    showPremiumToast(msg, 'danger');
                }
            });
        });
    }
});

// Delete holiday function
function deleteHoliday(uuid) {
    if (confirm('Are you sure you want to delete this holiday record?')) {
        $.ajax({
            url: `/holidays/${uuid}`,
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
                let msg = 'Failed to delete the holiday.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                showPremiumToast(msg, 'danger');
            }
        });
    }
}
</script>
@endsection

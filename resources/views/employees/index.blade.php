@extends('layouts.app')

@section('title', 'Employees Directory')

@push('styles')
<style>
    /* Premium Cards & Layout Rules */
    .employee-grid-card {
        background: var(--smarthr-card-bg);
        border: 1px solid var(--smarthr-border);
        border-radius: var(--smarthr-radius-lg);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        position: relative;
    }

    .employee-grid-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--smarthr-shadow-hover);
        border-color: rgba(79, 70, 229, 0.2);
    }

    /* Gradient Header Accent */
    .card-accent-gradient {
        height: 60px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.1) 0%, rgba(14, 165, 233, 0.1) 100%);
        border-bottom: 1px solid var(--smarthr-border);
    }

    /* Fallback Initials Avatar */
    .avatar-initials {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 24px;
        color: #ffffff;
        text-transform: uppercase;
        box-shadow: var(--smarthr-shadow-sm);
        border: 3px solid #ffffff;
    }

    /* Dynamic Random Colors based on Hash */
    .avatar-color-0 { background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%); }
    .avatar-color-1 { background: linear-gradient(135deg, #0ea5e9 0%, #38bdf8 100%); }
    .avatar-color-2 { background: linear-gradient(135deg, #10b981 0%, #34d399 100%); }
    .avatar-color-3 { background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); }
    .avatar-color-4 { background: linear-gradient(135deg, #ef4444 0%, #f87171 100%); }
    .avatar-color-5 { background: linear-gradient(135deg, #ec4899 0%, #f472b6 100%); }
    .avatar-color-6 { background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%); }

    /* Action Toolbar Styles */
    .quick-action-btn {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--smarthr-text-muted);
        border: 1px solid var(--smarthr-border);
        background: #ffffff;
        transition: var(--smarthr-transition);
        text-decoration: none;
    }

    .quick-action-btn:hover {
        background: #f8fafc;
        transform: translateY(-1px);
    }

    .quick-action-btn.view-profile:hover {
        color: var(--smarthr-primary);
        border-color: rgba(79, 70, 229, 0.3);
        background: var(--smarthr-primary-light);
    }

    .quick-action-btn.edit-profile:hover {
        color: var(--smarthr-warning);
        border-color: rgba(245, 158, 11, 0.3);
        background: #fef3c7;
    }

    .quick-action-btn.delete-profile:hover {
        color: var(--smarthr-danger);
        border-color: rgba(239, 68, 68, 0.3);
        background: #fee2e2;
    }

    /* Layout Safety Wrapper */
    .directory-wrapper {
        max-width: 100%;
        overflow-x: hidden;
    }

    /* Custom Scrollbar for responsive tables */
    .table-container {
        border-radius: var(--smarthr-radius-md);
        overflow: hidden;
        border: 1px solid var(--smarthr-border);
        background: #ffffff;
    }
</style>
@endpush

@section('content')
<div class="directory-wrapper fade-in">
    <!-- Header Area -->
    <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h1 class="h2 display-font mb-1">Staff Directory</h1>
            <div class="breadcrumb-custom">
                <i class="bi bi-house-door"></i>
                <span>/</span>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <span class="text-muted">Employees</span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('employees.import.index') }}" class="btn btn-outline-secondary shadow-sm d-flex align-items-center gap-2" style="border-radius: var(--smarthr-radius-md); font-weight: 600; padding: 10px 16px;">
                <i class="bi bi-file-earmark-arrow-up-fill"></i> Bulk Import
            </a>
            <a href="{{ route('employees.create') }}" class="btn btn-smarthr shadow-sm d-flex align-items-center gap-2">
                <i class="bi bi-person-plus-fill"></i> Add New Employee
            </a>
        </div>
    </div>

    <!-- Quick Statistics Panels -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
                <div class="stat-icon primary" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase" style="font-size: 10px; font-weight: 700; letter-spacing: 0.5px;">Total Staff</div>
                    <h4 class="fw-bold mb-0 text-dark" style="font-size: 20px;">{{ $employees->total() }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
                <div class="stat-icon success" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase" style="font-size: 10px; font-weight: 700; letter-spacing: 0.5px;">On Page</div>
                    <h4 class="fw-bold mb-0 text-dark" style="font-size: 20px;">{{ $employees->count() }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
                <div class="stat-icon info" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                    <i class="bi bi-building"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase" style="font-size: 10px; font-weight: 700; letter-spacing: 0.5px;">Departments</div>
                    <h4 class="fw-bold mb-0 text-dark" style="font-size: 20px;">{{ $departments->count() }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
                <div class="stat-icon warning" style="width: 44px; height: 44px; font-size: 18px; border-radius: 10px; flex-shrink: 0;">
                    <i class="bi bi-funnel-fill"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase" style="font-size: 10px; font-weight: 700; letter-spacing: 0.5px;">Filters</div>
                    <h4 class="fw-bold mb-0 text-dark" style="font-size: 20px;">{{ request('search') || request('department_id') ? 'Active' : 'None' }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Toggle Controls Toolbar -->
    <div class="smarthr-card border-light shadow-sm mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-stretch align-items-lg-center gap-3">
            <!-- Search and Filter Inputs -->
            <div class="d-flex flex-column flex-md-row gap-2 flex-grow-1">
                <div class="position-relative flex-grow-1" style="min-width: 240px;">
                    <input type="text" class="form-control py-2" id="searchDirectory" placeholder="Search name, code..." value="{{ request('search') }}" style="padding-left: 38px;">
                    <i class="bi bi-search position-absolute text-muted" style="left: 14px; top: 50%; transform: translateY(-50%); font-size: 14px;"></i>
                </div>
                <div class="position-relative flex-grow-1" style="min-width: 200px;">
                    <select class="form-select py-2" id="filterDepartment" style="padding-left: 38px;">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                    <i class="bi bi-building position-absolute text-muted" style="left: 14px; top: 50%; transform: translateY(-50%); font-size: 14px;"></i>
                </div>
                <button type="button" class="btn btn-secondary py-2 px-3 align-self-start align-self-md-auto" id="resetFilters" title="Reset Filters">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </button>
            </div>

            <!-- Visual Toggle View Mode Buttons -->
            <div class="d-flex align-items-center gap-2 border-start-lg ps-lg-3 mt-3 mt-lg-0">
                <span class="text-muted fw-semibold d-none d-sm-inline" style="font-size: 12.5px;">View Mode:</span>
                <div class="btn-group shadow-sm" role="group">
                    <button type="button" class="btn btn-secondary px-3 py-2" id="btnGridView" title="Grid Card Directory">
                        <i class="bi bi-grid-fill"></i>
                    </button>
                    <button type="button" class="btn btn-secondary px-3 py-2" id="btnTableView" title="Dense Table Directory">
                        <i class="bi bi-table"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 1. Grid Directory View Workspace -->
    <div id="directoryGrid" class="row g-4 mb-4">
        @forelse($employees as $emp)
            @php
                $statusColor = $emp->employment_status->color();
                $initials = '';
                if ($emp->first_name && $emp->last_name) {
                    $initials = substr($emp->first_name, 0, 1) . substr($emp->last_name, 0, 1);
                } else {
                    $initials = substr($emp->full_name, 0, 2);
                }
                // Generate a consistent color code index based on employee's code number or string length
                $colorIndex = (ord(substr($emp->full_name, 0, 1)) + ord(substr($emp->full_name, -1, 1))) % 7;
            @endphp
            <div class="col-sm-6 col-md-4 col-xl-3">
                <div class="employee-grid-card shadow-sm text-center">
                    <div class="card-accent-gradient"></div>
                    
                    <!-- Avatar Area -->
                    <div class="position-relative d-inline-block mt-minus-35" style="margin-top: -36px; z-index: 2;">
                        @if($emp->profile_photo_path)
                            <img src="{{ $emp->profile_photo_url }}" alt="{{ $emp->full_name }}" width="72" height="72" class="rounded-circle border border-3 border-white shadow-sm" style="object-fit: cover;">
                        @else
                            <div class="avatar-initials avatar-color-{{ $colorIndex }}">
                                {{ $initials }}
                            </div>
                        @endif
                        <span class="position-absolute bottom-0 end-0 p-1 bg-{{ $statusColor }} border border-2 border-white rounded-circle" style="width: 13px; height: 13px;" title="{{ $emp->employment_status->label() }}"></span>
                    </div>

                    <!-- Details Area -->
                    <div class="p-3">
                        <div class="badge bg-primary-subtle text-indigo font-monospace fw-bold mb-2" style="font-size: 11px; padding: 4px 8px; border-radius: 4px;">
                            {{ $emp->employee_code }}
                        </div>
                        <h5 class="fw-bold mb-1 text-dark text-truncate" style="font-size: 15px;" title="{{ $emp->full_name }}">
                            {{ $emp->full_name }}
                        </h5>
                        <p class="text-indigo fw-semibold mb-1 text-truncate" style="font-size: 12.5px;">
                            {{ $emp->designation?->name ?? 'N/A' }}
                        </p>
                        <p class="text-muted mb-3" style="font-size: 11.5px;">
                            <i class="bi bi-building me-1"></i>{{ $emp->department?->name ?? 'N/A' }}
                        </p>

                        <div class="border-top pt-3 text-start" style="font-size: 12.5px;">
                            <div class="d-flex align-items-center gap-2 mb-1.5 text-truncate" title="{{ $emp->email }}">
                                <i class="bi bi-envelope text-indigo"></i>
                                <span class="text-muted">{{ $emp->email }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="bi bi-calendar-check text-indigo"></i>
                                <span class="text-muted">Joined: {{ $emp->joining_date->format('d M Y') }}</span>
                            </div>
                        </div>

                        <!-- Action Toolbar -->
                        <div class="border-top pt-3 d-flex justify-content-center gap-2">
                            <a href="{{ route('employees.show', $emp->uuid) }}" class="quick-action-btn view-profile" title="View Dossier Profile">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                            <a href="{{ route('employees.edit', $emp->uuid) }}" class="quick-action-btn edit-profile" title="Edit Properties">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('employees.destroy', $emp->uuid) }}" method="POST" class="d-inline delete-employee-form">
                                @csrf 
                                @method('DELETE')
                                <button type="button" class="quick-action-btn delete-profile btn-delete-confirm" title="Remove Profile">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center">
                <div class="empty-state">
                    <div class="empty-state-icon bg-light text-muted">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5>No Employees Found</h5>
                    <p>There are no staff members matching the query or currently registered in this directory.</p>
                    <a href="{{ route('employees.create') }}" class="btn btn-sm btn-smarthr">
                        <i class="bi bi-person-plus-fill"></i> Register Employee
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- 2. Dense Table Directory View Workspace -->
    <div id="directoryTableWrapper" class="d-none mb-4 fade-in">
        <div class="table-container">
            <div class="table-responsive">
                <table class="table align-middle" id="employeesTable">
                    <thead>
                        <tr>
                            <th>Employee Details</th>
                            <th>ID Code</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Status</th>
                            <th>Joining Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $emp)
                            @php
                                $statusColor = $emp->employment_status->color();
                                $initials = '';
                                if ($emp->first_name && $emp->last_name) {
                                    $initials = substr($emp->first_name, 0, 1) . substr($emp->last_name, 0, 1);
                                } else {
                                    $initials = substr($emp->full_name, 0, 2);
                                }
                                $colorIndex = (ord(substr($emp->full_name, 0, 1)) + ord(substr($emp->full_name, -1, 1))) % 7;
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            @if($emp->profile_photo_path)
                                                <img src="{{ $emp->profile_photo_url }}" alt="{{ $emp->full_name }}" width="42" height="42" class="rounded-circle border border-2 border-white shadow-sm" style="object-fit: cover;">
                                            @else
                                                <div class="avatar-initials d-flex align-items-center justify-content-center fw-bold text-white text-uppercase rounded-circle avatar-color-{{ $colorIndex }}" style="width: 42px; height: 42px; font-size: 13.5px; border: 2px solid #ffffff;">
                                                    {{ $initials }}
                                                </div>
                                            @endif
                                            <span class="position-absolute bottom-0 end-0 p-1 bg-{{ $statusColor }} border border-light rounded-circle" style="width: 10px; height: 10px;" title="{{ $emp->employment_status->label() }}"></span>
                                        </div>
                                        <div>
                                            <div class="fw-bold" style="font-size: 13.5px; color: var(--smarthr-dark);">
                                                {{ $emp->full_name }}
                                            </div>
                                            <div class="text-muted d-flex align-items-center gap-1" style="font-size: 11.5px;">
                                                <i class="bi bi-envelope" style="font-size: 11px;"></i> {{ $emp->email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-indigo font-monospace fw-bold" style="padding: 6px 10px; border-radius: 6px;">
                                        {{ $emp->employee_code }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark" style="font-size: 13px;">
                                        {{ $emp->department?->name ?? 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="text-muted" style="font-size: 13px;">
                                        {{ $emp->designation?->name ?? 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $statusColor }}-subtle uppercase" style="font-size: 10.5px; padding: 5px 10px; font-weight: 700;">
                                        {{ $emp->employment_status->label() }}
                                    </span>
                                </td>
                                <td>
                                    <div class="text-dark fw-medium" style="font-size: 13px;">
                                        {{ $emp->joining_date->format('d M Y') }}
                                    </div>
                                    <div class="text-muted" style="font-size: 11px;">
                                        {{ $emp->joining_date->diffForHumans() }}
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('employees.show', $emp->uuid) }}" class="btn btn-sm btn-light border border-light text-primary shadow-sm" style="border-radius: 8px; width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;" title="View Dossier Profile">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
                                        <a href="{{ route('employees.edit', $emp->uuid) }}" class="btn btn-sm btn-light border border-light text-warning shadow-sm" style="border-radius: 8px; width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;" title="Edit Properties">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('employees.destroy', $emp->uuid) }}" method="POST" class="d-inline-block delete-employee-form">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-light border border-light text-danger shadow-sm btn-delete-confirm" style="border-radius: 8px; width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;" title="Remove Profile">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="empty-state">
                                        <div class="empty-state-icon bg-light text-muted">
                                            <i class="bi bi-people"></i>
                                        </div>
                                        <h5>No Employees Found</h5>
                                        <p>There are no staff members registered matching the active filter properties.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Paginator Links -->
    @if($employees->hasPages())
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 mt-4 pt-3 border-top border-light">
            <div class="text-muted font-monospace text-center text-sm-start" style="font-size: 12px;">
                Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }} of {{ $employees->total() }} staff members
            </div>
            <div>
                {{ $employees->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Toggle view mode function
        function setViewMode(mode) {
            if (mode === 'table') {
                $('#directoryGrid').addClass('d-none');
                $('#directoryTableWrapper').removeClass('d-none');
                
                $('#btnTableView').addClass('btn-indigo text-white').removeClass('btn-secondary');
                $('#btnGridView').addClass('btn-secondary').removeClass('btn-indigo text-white');
            } else {
                $('#directoryGrid').removeClass('d-none');
                $('#directoryTableWrapper').addClass('d-none');
                
                $('#btnGridView').addClass('btn-indigo text-white').removeClass('btn-secondary');
                $('#btnTableView').addClass('btn-secondary').removeClass('btn-indigo text-white');
            }
            localStorage.setItem('employee_view_mode', mode);
        }

        // Initialize view mode from localStorage
        const activeViewMode = localStorage.getItem('employee_view_mode') || 'grid';
        setViewMode(activeViewMode);

        // Bind clicks
        $('#btnGridView').on('click', function() { setViewMode('grid'); });
        $('#btnTableView').on('click', function() { setViewMode('table'); });

        // Search trigger on Enter key
        $('#searchDirectory').on('keypress', function(e) {
            if (e.which === 13) {
                const search = $(this).val();
                let url = new URL(window.location.href);
                if (search) {
                    url.searchParams.set('search', search);
                } else {
                    url.searchParams.delete('search');
                }
                window.location.href = url.toString();
            }
        });

        // Dropdown dynamic filter trigger
        $('#filterDepartment').on('change', function() {
            const deptId = $(this).val();
            let url = new URL(window.location.href);
            if (deptId) {
                url.searchParams.set('department_id', deptId);
            } else {
                url.searchParams.delete('department_id');
            }
            window.location.href = url.toString();
        });

        // Reset all directory filters
        $('#resetFilters').on('click', function() {
            window.location.href = "{{ route('employees.index') }}";
        });

        // Safe Confirmation Modals instead of native alert/confirm dialogs
        $('.btn-delete-confirm').on('click', function() {
            const form = $(this).closest('form');
            
            // Create elegant HTML dynamic confirm modal
            const confirmModal = $(`
                <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
                    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                        <div class="modal-content shadow-lg border-0" style="border-radius: var(--smarthr-radius-lg);">
                            <div class="modal-body text-center p-4">
                                <div class="stat-icon danger mx-auto mb-3" style="width: 56px; height: 56px; border-radius: 50%; background-color: #fee2e2; color: var(--smarthr-danger);">
                                    <i class="bi bi-exclamation-triangle-fill" style="font-size: 24px;"></i>
                                </div>
                                <h5 class="fw-bold mb-2 display-font">Delete Employee Profile?</h5>
                                <p class="text-muted mb-4" style="font-size: 13px; line-height: 1.45;">This operation will completely terminate this employee's active dossier, compensation properties, shifts, and historical timelines. This action is irreversible.</p>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="button" class="btn btn-secondary flex-grow-1" data-bs-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-danger flex-grow-1" id="btnConfirmDeleteAction">Delete Profile</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `);

            $('body').append(confirmModal);
            const modalObj = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
            modalObj.show();

            // Handle confirm click
            $('#btnConfirmDeleteAction').on('click', function() {
                modalObj.hide();
                form.submit();
            });

            // Clean up modal after hide
            document.getElementById('deleteConfirmModal').addEventListener('hidden.bs.modal', function() {
                $(this).remove();
            });
        });
    });
</script>
@endpush

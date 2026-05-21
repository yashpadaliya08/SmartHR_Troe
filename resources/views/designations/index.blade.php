@extends('layouts.app')

@section('title', 'Designations')

@section('content')
<div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
    <div>
        <h1 class="h2 display-font mb-1">Designations</h1>
        <div class="breadcrumb-custom">
            <i class="bi bi-house-door"></i>
            <span>/</span>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
            <span class="text-muted">Designations</span>
        </div>
    </div>
    <button class="btn btn-smarthr shadow-sm" data-bs-toggle="modal" data-bs-target="#desigModal" onclick="openCreateModal()">
        <i class="bi bi-plus-lg me-2"></i>Add Designation
    </button>
</div>

<!-- Quick Statistics Summary Panels -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon primary" style="width: 48px; height: 48px; font-size: 20px; border-radius: 12px;">
                <i class="bi bi-award-fill"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Total Positions</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 22px;">{{ $designations->total() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon success" style="width: 48px; height: 48px; font-size: 20px; border-radius: 12px;">
                <i class="bi bi-clipboard-check-fill"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Active Titles</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 22px;">
                    {{ $designations->where('is_active', true)->count() }}
                </h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon info" style="width: 48px; height: 48px; font-size: 20px; border-radius: 12px;">
                <i class="bi bi-bar-chart-steps"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Average Level Grade</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 22px;">
                    Lvl {{ round($designations->avg('level') ?: 1, 1) }}
                </h4>
            </div>
        </div>
    </div>
</div>

<!-- Designations Card -->
<div class="smarthr-card border-light shadow-sm fade-in">
    <!-- Responsive Table -->
    <div class="table-container">
        <div class="table-responsive">
        <table class="table align-middle" id="designationsTable">
            <thead>
                <tr>
                    <th style="width: 30%;">Designation Details</th>
                    <th>Code</th>
                    <th>Department Context</th>
                    <th>Job Level</th>
                    <th>Employees</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($designations as $desig)
                    <tr>
                        <td>
                            <div>
                                <div class="fw-bold text-dark" style="font-size: 14.5px;">
                                    {{ $desig->name }}
                                </div>
                                @if($desig->description)
                                    <div class="text-muted text-truncate" style="font-size: 11.5px; max-width: 250px;" title="{{ $desig->description }}">
                                        {{ $desig->description }}
                                    </div>
                                @else
                                    <div class="text-muted italic" style="font-size: 11.5px;">No description log.</div>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-indigo font-monospace fw-bold" style="padding: 6px 10px; border-radius: 6px;">
                                {{ $desig->code }}
                            </span>
                        </td>
                        <td>
                            @if($desig->department)
                                <div class="d-flex align-items-center gap-1.5 text-dark" style="font-size: 13px; font-weight: 500;">
                                    <span class="badge bg-primary-subtle text-primary fw-semibold" style="font-size: 11px; padding: 4px 8px;">
                                        <i class="bi bi-building me-1"></i>{{ $desig->department->name }}
                                    </span>
                                </div>
                            @else
                                <span class="badge bg-secondary-subtle text-muted fw-semibold" style="font-size: 11px; padding: 4px 8px;">
                                    <i class="bi bi-globe me-1"></i>Global Scope
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border font-monospace fw-bold" style="padding: 5px 10px;">
                                Level {{ $desig->level }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-light text-dark border font-monospace fw-bold" style="padding: 5px 9px;">
                                    {{ $desig->employees_count }}
                                </span>
                                <span class="text-muted" style="font-size: 12px;">Staff</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $desig->is_active ? 'success' : 'secondary' }}-subtle uppercase" style="font-size: 10.5px; padding: 5px 10px; font-weight: 700;">
                                {{ $desig->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-sm btn-light border border-light text-warning shadow-sm" style="border-radius: 8px; width: 32px; height: 32px; padding: 0;" title="Edit Designation" onclick="editDesig('{{ $desig->uuid }}','{{ addslashes($desig->name) }}','{{ addslashes($desig->code) }}','{{ $desig->level }}','{{ addslashes($desig->description) }}','{{ $desig->department_id }}')">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('designations.destroy', $desig->uuid) }}" method="POST" class="d-inline delete-desig-form">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-light border border-light text-danger shadow-sm btn-delete-confirm" style="border-radius: 8px; width: 32px; height: 32px; padding: 0;" title="Remove Designation">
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
                                    <i class="bi bi-award"></i>
                                </div>
                                <h5>No Designations Found</h5>
                                <p>There are no operational designations configured in the organizational directory.</p>
                                <button type="button" class="btn btn-sm btn-smarthr" data-bs-toggle="modal" data-bs-target="#desigModal" onclick="openCreateModal()">
                                    <i class="bi bi-plus-lg"></i> Add First Designation
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

    <!-- Paginator Links -->
    @if($designations->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top border-light">
            <div class="text-muted font-monospace" style="font-size: 12px;">
                Showing {{ $designations->firstItem() }} to {{ $designations->lastItem() }} of {{ $designations->total() }} designations
            </div>
            <div>
                {{ $designations->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

<!-- Modal Form -->
<div class="modal fade" id="desigModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--smarthr-radius-lg);">
            <form id="desigForm" method="POST" action="{{ route('designations.store') }}">
                @csrf
                <div id="desigMethod"></div>
                <div class="modal-header border-bottom border-light p-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stat-icon primary" style="width: 32px; height: 32px; font-size: 14px; border-radius: 8px;">
                            <i class="bi bi-award-fill" id="modalTitleIcon"></i>
                        </div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="desigModalLabel" style="font-size: 16px;">Add Designation</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label" for="desigName">Designation Title <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="desigName" class="form-control" required placeholder="e.g. Senior Software Engineer, Operations Manager">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="desigCode">Designation Code <span class="text-danger">*</span></label>
                        <input type="text" name="code" id="desigCode" class="form-control font-monospace fw-bold text-indigo" required placeholder="e.g. SSE, OM">
                        <div class="form-text" style="font-size: 11px;">Must be a unique shorthand identifier.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="desigLevel">Hierarchy Level (Grade)</label>
                        <input type="number" name="level" id="desigLevel" class="form-control font-monospace" value="1" min="1" required>
                        <div class="form-text" style="font-size: 11px;">Grade hierarchy rank. Lower numbers represent higher ranks or vice-versa.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="desigDesc">Description</label>
                        <textarea name="description" id="desigDesc" class="form-control" rows="3" placeholder="Brief outline of role expectations and responsibilities..."></textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label" for="desigDepartment">Associated Department</label>
                        <select name="department_id" id="desigDepartment" class="form-select">
                            <option value="">None (Global / All)</option>
                        </select>
                        <div class="form-text" style="font-size: 11px;">Select the operational unit this role is assigned to.</div>
                    </div>
                </div>
                <div class="modal-footer border-top border-light p-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-smarthr" id="btnSubmitModal">Create Designation</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let departmentsLoaded = false;
    
    function loadDepartments(callback) {
        if (departmentsLoaded) {
            if (callback) callback();
            return;
        }
        
        const selectObj = $('#desigDepartment');
        selectObj.html('<option value="">Loading Departments...</option>');
        
        $.get('/departments?per_page=100', function(res) {
            let html = '<option value="">None (Global / All)</option>';
            if (res.success && res.data && res.data.data) {
                res.data.data.forEach(dept => {
                    html += `<option value="${dept.id}">${dept.name}</option>`;
                });
                departmentsLoaded = true;
            } else {
                html = '<option value="">No departments found</option>';
            }
            selectObj.html(html);
            if (callback) callback();
        }).fail(function() {
            selectObj.html('<option value="">Failed to load departments</option>');
        });
    }

    function openCreateModal() {
        document.getElementById('desigForm').action = "{{ route('designations.store') }}";
        document.getElementById('desigMethod').innerHTML = '';
        document.getElementById('desigName').value = '';
        document.getElementById('desigCode').value = '';
        document.getElementById('desigLevel').value = '1';
        document.getElementById('desigDesc').value = '';
        
        document.getElementById('desigModalLabel').textContent = 'Add Designation';
        document.getElementById('btnSubmitModal').textContent = 'Create Designation';
        document.getElementById('modalTitleIcon').className = 'bi bi-award-fill';
        
        loadDepartments();
    }

    function editDesig(uuid, name, code, level, desc, departmentId) {
        document.getElementById('desigForm').action = `/designations/${uuid}`;
        document.getElementById('desigMethod').innerHTML = '@method("PUT")';
        document.getElementById('desigName').value = name;
        document.getElementById('desigCode').value = code;
        document.getElementById('desigLevel').value = level;
        document.getElementById('desigDesc').value = desc || '';
        
        document.getElementById('desigModalLabel').textContent = 'Edit Designation';
        document.getElementById('btnSubmitModal').textContent = 'Save Changes';
        document.getElementById('modalTitleIcon').className = 'bi bi-pencil-square';
        
        loadDepartments(function() {
            $('#desigDepartment').val(departmentId || '');
        });
        
        const modalObj = new bootstrap.Modal(document.getElementById('desigModal'));
        modalObj.show();
    }

    $(document).ready(function() {
        // Safe Confirmation Modals instead of native alert/confirm dialogs
        $('.btn-delete-confirm').on('click', function() {
            const form = $(this).closest('form');
            
            // Create elegant HTML dynamic confirm modal
            const confirmModal = $(`
                <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
                    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                        <div class="modal-content shadow-lg border-0">
                            <div class="modal-body text-center p-4">
                                <div class="stat-icon danger mx-auto mb-3" style="width: 56px; height: 56px; border-radius: 50%; background-color: #fee2e2; color: var(--smarthr-danger);">
                                    <i class="bi bi-exclamation-triangle-fill" style="font-size: 24px;"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Delete Designation?</h5>
                                <p class="text-muted mb-4" style="font-size: 13px;">This operation will terminate this designation's registry. Employees belonging to this role will be unassigned from designation titles.</p>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="button" class="btn btn-secondary flex-grow-1" data-bs-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-danger flex-grow-1" id="btnConfirmDeleteAction">Delete Role</button>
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


@extends('layouts.app')

@section('title', 'Departments')

@section('content')
<div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
    <div>
        <h1 class="h2 display-font mb-1">Departments</h1>
        <div class="breadcrumb-custom">
            <i class="bi bi-house-door"></i>
            <span>/</span>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
            <span class="text-muted">Departments</span>
        </div>
    </div>
    <button class="btn btn-smarthr shadow-sm" data-bs-toggle="modal" data-bs-target="#deptModal" onclick="openCreateModal()">
        <i class="bi bi-plus-lg me-2"></i>Add Department
    </button>
</div>

<!-- Quick Statistics Summary Panels -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon primary" style="width: 48px; height: 48px; font-size: 20px; border-radius: 12px;">
                <i class="bi bi-building"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Total Departments</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 22px;">{{ $departments->total() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon success" style="width: 48px; height: 48px; font-size: 20px; border-radius: 12px;">
                <i class="bi bi-building-check"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Active Units</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 22px;">
                    {{ $departments->where('is_active', true)->count() }}
                </h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="smarthr-card border-light shadow-sm p-3 d-flex align-items-center gap-3">
            <div class="stat-icon info" style="width: 48px; height: 48px; font-size: 20px; border-radius: 12px;">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Associated Staff</div>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 22px;">
                    {{ $departments->sum('employees_count') }}
                </h4>
            </div>
        </div>
    </div>
</div>

<!-- Department Card -->
<div class="smarthr-card border-light shadow-sm fade-in">
    <!-- Responsive Table -->
    <div class="table-container">
        <div class="table-responsive">
        <table class="table align-middle" id="departmentsTable">
            <thead>
                <tr>
                    <th style="width: 30%;">Department Details</th>
                    <th>Code</th>
                    <th>Parent Structure</th>
                    <th>Employees</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $dept)
                    <tr>
                        <td>
                            <div>
                                <div class="fw-bold" style="font-size: 14.5px; color: var(--smarthr-dark);">
                                    {{ $dept->name }}
                                </div>
                                @if($dept->description)
                                    <div class="text-muted text-truncate" style="font-size: 11.5px; max-width: 250px;" title="{{ $dept->description }}">
                                        {{ $dept->description }}
                                    </div>
                                @else
                                    <div class="text-muted italic" style="font-size: 11.5px;">No description provided.</div>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-indigo font-monospace fw-bold" style="padding: 6px 10px; border-radius: 6px;">
                                {{ $dept->code }}
                            </span>
                        </td>
                        <td>
                            @if($dept->parent)
                                <div class="d-flex align-items-center gap-1.5 text-dark" style="font-size: 13px; font-weight: 500;">
                                    <i class="bi bi-diagram-3-fill text-indigo" style="font-size: 12px;"></i>
                                    {{ $dept->parent->name }}
                                </div>
                            @else
                                <span class="text-muted" style="font-size: 13px; font-style: italic;">— (Root Level)</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-light text-dark border font-monospace fw-bold" style="padding: 5px 9px;">
                                    {{ $dept->employees_count }}
                                </span>
                                <span class="text-muted" style="font-size: 12px;">Staff</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $dept->is_active ? 'success' : 'secondary' }}-subtle uppercase" style="font-size: 10.5px; padding: 5px 10px; font-weight: 700;">
                                {{ $dept->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-sm btn-light border border-light text-warning shadow-sm" style="border-radius: 8px; width: 32px; height: 32px; padding: 0;" title="Edit Department" onclick="editDept('{{ $dept->uuid }}','{{ addslashes($dept->name) }}','{{ addslashes($dept->code) }}','{{ addslashes($dept->description) }}','{{ $dept->parent_id }}')">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('departments.destroy', $dept->uuid) }}" method="POST" class="d-inline delete-dept-form">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-light border border-light text-danger shadow-sm btn-delete-confirm" style="border-radius: 8px; width: 32px; height: 32px; padding: 0;" title="Remove Department">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="empty-state">
                                <div class="empty-state-icon bg-light text-muted">
                                    <i class="bi bi-building"></i>
                                </div>
                                <h5>No Departments Found</h5>
                                <p>There are no operational departments configured in the organizational directory.</p>
                                <button type="button" class="btn btn-sm btn-smarthr" data-bs-toggle="modal" data-bs-target="#deptModal" onclick="openCreateModal()">
                                    <i class="bi bi-plus-lg"></i> Add First Department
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
    @if($departments->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top border-light">
            <div class="text-muted font-monospace" style="font-size: 12px;">
                Showing {{ $departments->firstItem() }} to {{ $departments->lastItem() }} of {{ $departments->total() }} departments
            </div>
            <div>
                {{ $departments->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

<!-- Modal Form -->
<div class="modal fade" id="deptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--smarthr-radius-lg);">
            <form id="deptForm" method="POST" action="{{ route('departments.store') }}">
                @csrf
                <div id="deptMethod"></div>
                <div class="modal-header border-bottom border-light p-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stat-icon primary" style="width: 32px; height: 32px; font-size: 14px; border-radius: 8px;">
                            <i class="bi bi-building-add" id="modalTitleIcon"></i>
                        </div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="deptModalLabel" style="font-size: 16px;">Add Department</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label" for="deptName">Department Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="deptName" class="form-control" required placeholder="e.g. Engineering, Human Resources">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="deptCode">Department Code <span class="text-danger">*</span></label>
                        <input type="text" name="code" id="deptCode" class="form-control font-monospace fw-bold text-indigo" required placeholder="e.g. ENG, HR">
                        <div class="form-text" style="font-size: 11px;">Must be a unique shorthand identifier.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="deptDesc">Description</label>
                        <textarea name="description" id="deptDesc" class="form-control" rows="3" placeholder="Brief outline of operations and responsibilities..."></textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label" for="deptParent">Parent Structure</label>
                        <select name="parent_id" id="deptParent" class="form-select">
                            <option value="">None (Root Department)</option>
                            @foreach($departments as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top border-light p-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-smarthr" id="btnSubmitModal">Create Department</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openCreateModal() {
        document.getElementById('deptForm').action = "{{ route('departments.store') }}";
        document.getElementById('deptMethod').innerHTML = '';
        document.getElementById('deptName').value = '';
        document.getElementById('deptCode').value = '';
        document.getElementById('deptDesc').value = '';
        document.getElementById('deptParent').value = '';
        
        document.getElementById('deptModalLabel').textContent = 'Add Department';
        document.getElementById('btnSubmitModal').textContent = 'Create Department';
        document.getElementById('modalTitleIcon').className = 'bi bi-building-add';
    }

    function editDept(uuid, name, code, desc, parentId) {
        document.getElementById('deptForm').action = `/departments/${uuid}`;
        document.getElementById('deptMethod').innerHTML = '@method("PUT")';
        document.getElementById('deptName').value = name;
        document.getElementById('deptCode').value = code;
        document.getElementById('deptDesc').value = desc || '';
        document.getElementById('deptParent').value = parentId || '';
        
        document.getElementById('deptModalLabel').textContent = 'Edit Department';
        document.getElementById('btnSubmitModal').textContent = 'Save Changes';
        document.getElementById('modalTitleIcon').className = 'bi bi-pencil-square';
        
        const modalObj = new bootstrap.Modal(document.getElementById('deptModal'));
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
                                <h5 class="fw-bold mb-2">Delete Department?</h5>
                                <p class="text-muted mb-4" style="font-size: 13px;">This operation will terminate this department's registry. Employees belonging to this unit will be unassigned from department roles.</p>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="button" class="btn btn-secondary flex-grow-1" data-bs-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-danger flex-grow-1" id="btnConfirmDeleteAction">Delete Unit</button>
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


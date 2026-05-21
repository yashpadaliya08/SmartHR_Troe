@extends('layouts.app')

@section('title', 'Salary Structures')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gradient font-outfit">Salary Structures</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Payroll</a></li>
                    <li class="breadcrumb-item active text-primary" aria-current="page">Salary Structures</li>
                </ol>
            </nav>
        </div>
        <div>
            <button class="btn btn-primary btn-smarthr d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#createStructureModal">
                <i class="bi bi-plus-circle"></i> New Structure
            </button>
        </div>
    </div>

    <div class="row g-4">
        <!-- Structure Cards List -->
        <div class="col-lg-7 col-xl-8">
            <div class="row g-3" id="structuresList">
                @forelse($structures as $structure)
                    <div class="col-md-6" id="structure-card-{{ $structure->uuid }}">
                        <div class="card smarthr-card border-start-primary h-100 position-relative">
                            <div class="card-body d-flex flex-column justify-content-between p-4">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title mb-0 text-dark font-outfit">{{ $structure->name }}</h5>
                                        <span class="badge {{ $structure->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} rounded-pill">
                                            {{ $structure->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                    <p class="text-muted small mb-3">{{ Str::limit($structure->description ?? 'No description provided.', 80) }}</p>
                                    
                                    <div class="mb-4">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <span class="text-muted small">Code:</span>
                                            <code class="px-2 py-1 bg-light text-primary rounded small fw-bold">{{ $structure->code }}</code>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="text-muted small">Assigned Employees:</span>
                                            <span class="badge bg-indigo-subtle text-indigo rounded-pill fw-bold">
                                                {{ $structure->employee_salaries_count ?? 0 }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap gap-1 mb-4">
                                        @foreach($structure->components->take(4) as $comp)
                                            @php
                                                $badgeClass = 'bg-light text-dark';
                                                if ($comp->type === 'earning') {
                                                    $badgeClass = $comp->calculation_type === 'percentage' ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success';
                                                } else {
                                                    $badgeClass = 'bg-danger-subtle text-danger';
                                                }
                                            @endphp
                                            <span class="badge {{ $badgeClass }} small" style="font-size: 11px;">
                                                {{ $comp->code }}
                                            </span>
                                        @endforeach
                                        @if($structure->components->count() > 4)
                                            <span class="badge bg-light text-muted small" style="font-size: 11px;">
                                                +{{ $structure->components->count() - 4 }} more
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="d-flex gap-2 border-top pt-3 mt-auto">
                                    <button class="btn btn-light btn-sm flex-grow-1 btn-view-details" data-uuid="{{ $structure->uuid }}">
                                        <i class="bi bi-eye"></i> View Details
                                    </button>
                                    <button class="btn btn-outline-secondary btn-sm btn-edit-structure" data-uuid="{{ $structure->uuid }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm btn-delete-structure" data-uuid="{{ $structure->uuid }}" {{ $structure->employee_salaries_count > 0 ? 'disabled' : '' }}>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card smarthr-card p-5 text-center empty-state">
                            <div class="empty-state-icon mb-3">
                                <i class="bi bi-wallet2 fs-1 text-muted"></i>
                            </div>
                            <h4 class="font-outfit text-dark mb-2">No Salary Structures Defined</h4>
                            <p class="text-muted mb-4">Create custom salary packages with structured earning and deduction components.</p>
                            <button class="btn btn-primary btn-smarthr mx-auto gap-2" data-bs-toggle="modal" data-bs-target="#createStructureModal">
                                <i class="bi bi-plus-circle"></i> Create First Structure
                            </button>
                        </div>
                    </div>
                @endforelse
            </div>
            
            <div class="mt-4 d-flex justify-content-center">
                {{ $structures->links() }}
            </div>
        </div>

        <!-- Detail Drawer / Right Panel -->
        <div class="col-lg-5 col-xl-4">
            <div class="card smarthr-card shadow-sm h-100" id="detailPanel">
                <div class="card-body p-4 d-flex flex-column justify-content-center align-items-center text-center text-muted h-100" id="emptyDetailState" style="min-height: 400px;">
                    <i class="bi bi-arrow-left-circle fs-1 text-primary mb-3"></i>
                    <h5 class="font-outfit text-dark mb-1">Select a Salary Structure</h5>
                    <p class="small mb-0">Click "View Details" on any package to inspect component ratios, pro-rate weights, and assign to employees.</p>
                </div>

                <div class="card-body p-4 d-flex flex-column justify-content-between h-100 d-none" id="activeDetailState">
                    <div>
                        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
                            <div>
                                <h4 class="font-outfit text-dark mb-1" id="detailName">-</h4>
                                <code class="px-2 py-1 bg-light text-primary rounded small fw-bold" id="detailCode">-</code>
                            </div>
                            <button type="button" class="btn-close" id="closeDetailPanel"></button>
                        </div>

                        <p class="text-muted small mb-4" id="detailDescription">-</p>

                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold d-flex justify-content-between align-items-center">
                                Live Calculation Preview
                                <span class="badge bg-indigo text-white" id="previewBaseAmount">Basic: ₹50,000</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">₹</span>
                                <input type="number" class="form-control font-monospace" id="detailPreviewBasicInput" value="50000" placeholder="Enter Basic Salary">
                            </div>
                            <small class="text-muted mt-1 d-block" style="font-size: 11px;">Calculations update automatically based on percentages of basic salary.</small>
                        </div>

                        <h6 class="font-outfit text-dark mb-3 border-bottom pb-2">Component Breakdown</h6>
                        <div class="table-responsive mb-4" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm align-middle">
                                <thead>
                                    <tr class="text-muted small">
                                        <th>Component</th>
                                        <th>Type</th>
                                        <th>Ratio / Value</th>
                                        <th class="text-end">Monthly</th>
                                    </tr>
                                </thead>
                                <tbody id="detailComponentsTable" class="font-monospace small">
                                    <!-- Dynamic rows -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="border-top pt-4 mt-auto">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Gross Earnings:</span>
                            <span class="font-monospace fw-bold text-success" id="detailGrossText">₹0.00</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Total Deductions:</span>
                            <span class="font-monospace fw-bold text-danger" id="detailDeductionsText">₹0.00</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-top pt-2 mb-4">
                            <span class="text-dark fw-bold">Net Payout:</span>
                            <span class="font-monospace fs-5 fw-bold text-primary" id="detailNetText">₹0.00</span>
                        </div>

                        <button class="btn btn-primary btn-smarthr w-100 d-flex align-items-center justify-content-center gap-2" id="btnAssignStructure">
                            <i class="bi bi-person-plus"></i> Assign to Employee
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CREATE/EDIT STRUCTURE MODAL -->
<div class="modal fade" id="createStructureModal" tabindex="-1" aria-labelledby="createStructureModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-outfit" id="createStructureModalLabel">Create Salary Structure</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Step Navigation -->
                <div class="d-flex justify-content-between align-items-center mb-4 position-relative px-5">
                    <div class="position-absolute start-0 end-0 top-50 translate-middle-y bg-light" style="height: 4px; z-index: 1;"></div>
                    <div class="position-absolute start-0 end-0 top-50 translate-middle-y bg-primary" id="stepProgressBar" style="height: 4px; width: 0%; z-index: 2; transition: all 0.3s ease;"></div>
                    
                    <div class="step-indicator active text-center position-relative" data-step="1" style="z-index: 3;">
                        <div class="step-circle bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-1 font-outfit shadow-sm" style="width: 36px; height: 36px; font-weight: bold;">1</div>
                        <span class="small text-dark fw-medium">Details</span>
                    </div>
                    <div class="step-indicator text-center position-relative" data-step="2" style="z-index: 3;">
                        <div class="step-circle bg-white border text-muted rounded-circle d-flex align-items-center justify-content-center mx-auto mb-1 font-outfit" style="width: 36px; height: 36px; font-weight: bold;">2</div>
                        <span class="small text-muted">Components</span>
                    </div>
                    <div class="step-indicator text-center position-relative" data-step="3" style="z-index: 3;">
                        <div class="step-circle bg-white border text-muted rounded-circle d-flex align-items-center justify-content-center mx-auto mb-1 font-outfit" style="width: 36px; height: 36px; font-weight: bold;">3</div>
                        <span class="small text-muted">Preview</span>
                    </div>
                </div>

                <form id="structureForm" autocomplete="off">
                    @csrf
                    <input type="hidden" id="structureUuid" name="uuid">
                    
                    <!-- STEP 1: Basic Info -->
                    <div class="step-section" id="stepSection1">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="structureName" class="form-label small fw-medium">Structure Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="structureName" name="name" required placeholder="e.g. Senior Developer Standard Package">
                            </div>
                            <div class="col-md-4">
                                <label for="structureCode" class="form-label small fw-medium">Structure Code</label>
                                <input type="text" class="form-control" id="structureCode" name="code" placeholder="STR-XXXXX">
                                <small class="text-muted" style="font-size: 11px;">Leave empty to autogenerate.</small>
                            </div>
                            <div class="col-12">
                                <label for="structureDescription" class="form-label small fw-medium">Description</label>
                                <textarea class="form-control" id="structureDescription" name="description" rows="3" placeholder="Explain the context or department specific usage..."></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" role="switch" id="structureIsActive" name="is_active" value="1" checked>
                                    <label class="form-check-label small fw-medium" for="structureIsActive">Activate structure immediately</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: Components Selection & Weights -->
                    <div class="step-section d-none" id="stepSection2">
                        <div class="alert alert-info border-0 bg-light-subtle d-flex align-items-center gap-3 py-2 px-3 mb-3">
                            <i class="bi bi-info-circle text-primary fs-5"></i>
                            <span class="small text-muted">Select components to include in this structure. Drag components to sort their calculation order. Percentage metrics calculate relative to the <strong>BASIC</strong> salary.</span>
                        </div>

                        <div class="card smarthr-card border p-3">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead>
                                        <tr class="text-muted small">
                                            <th style="width: 40px;"></th>
                                            <th style="width: 40px;">Include</th>
                                            <th>Component</th>
                                            <th style="width: 160px;">Calc Type</th>
                                            <th style="width: 180px;">Amount / Pct</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modalComponentsList">
                                        @foreach($components as $component)
                                            <tr class="component-row" data-id="{{ $component->id }}" data-code="{{ $component->code }}" data-type="{{ $component->type }}" style="cursor: move;">
                                                <td class="text-center text-muted">
                                                    <i class="bi bi-grip-vertical fs-5 drag-handle" style="cursor: grab;"></i>
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox" class="form-check-input component-checkbox" value="{{ $component->id }}" 
                                                           id="comp-chk-{{ $component->id }}"
                                                           {{ $component->code === 'BASIC' ? 'checked disabled' : '' }}>
                                                </td>
                                                <td>
                                                    <label for="comp-chk-{{ $component->id }}" class="form-label mb-0 fw-medium d-block" style="cursor: pointer;">
                                                        {{ $component->name }}
                                                        <span class="badge {{ $component->type === 'earning' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} ms-1" style="font-size: 9px;">
                                                            {{ strtoupper($component->type) }}
                                                        </span>
                                                        <span class="text-muted font-monospace small d-block" style="font-size: 10px;">{{ $component->code }}</span>
                                                    </label>
                                                </td>
                                                <td>
                                                    <select class="form-select form-select-sm component-calc-type" {{ $component->code === 'BASIC' ? 'disabled' : '' }}>
                                                        <option value="flat" {{ $component->calculation_type === 'flat' ? 'selected' : '' }}>Fixed Flat Amount</option>
                                                        <option value="percentage" {{ $component->calculation_type === 'percentage' ? 'selected' : '' }}>% of Basic Salary</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <span class="input-group-text component-input-addon">{{ $component->calculation_type === 'flat' ? '₹' : '%' }}</span>
                                                        <input type="number" step="any" class="form-control form-control-sm font-monospace component-value" 
                                                               value="{{ $component->code === 'BASIC' ? 0 : ($component->calculation_type === 'flat' ? floatval($component->default_amount) : floatval($component->default_amount)) }}"
                                                               {{ $component->code === 'BASIC' ? 'disabled' : '' }}>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3: Live Preview -->
                    <div class="step-section d-none" id="stepSection3">
                        <div class="row mb-4">
                            <div class="col-md-6 mx-auto">
                                <label for="previewBasicInput" class="form-label text-muted small fw-medium text-center d-block">Test Sample Basic Salary Amount</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">₹</span>
                                    <input type="number" class="form-control font-monospace text-center fs-5 fw-bold text-primary" id="previewBasicInput" value="50000" placeholder="Enter Basic">
                                </div>
                            </div>
                        </div>

                        <div class="card smarthr-card border p-3">
                            <h6 class="font-outfit text-dark mb-3 border-bottom pb-2">Monthly Payout Breakdown Preview</h6>
                            <div class="table-responsive mb-4" style="max-height: 250px;">
                                <table class="table table-sm align-middle">
                                    <thead>
                                        <tr class="text-muted small">
                                            <th>Component</th>
                                            <th>Code</th>
                                            <th>Type</th>
                                            <th>Calculation Rule</th>
                                            <th class="text-end">Amount (Monthly)</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modalPreviewTable" class="font-monospace small">
                                        <!-- Computed preview will be written here -->
                                    </tbody>
                                </table>
                            </div>

                            <div class="row g-3 bg-light p-3 rounded border">
                                <div class="col-md-4 text-center">
                                    <span class="text-muted small d-block mb-1">Gross Earnings:</span>
                                    <h4 class="font-monospace text-success fw-bold" id="modalGrossText">₹0.00</h4>
                                </div>
                                <div class="col-md-4 text-center border-start border-end">
                                    <span class="text-muted small d-block mb-1">Total Deductions:</span>
                                    <h4 class="font-monospace text-danger fw-bold" id="modalDeductionsText">₹0.00</h4>
                                </div>
                                <div class="col-md-4 text-center">
                                    <span class="text-dark small fw-medium d-block mb-1">Net Monthly Salary:</span>
                                    <h4 class="font-monospace text-primary fw-bold" id="modalNetText">₹0.00</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-light btn-sm" id="btnPrevStep" disabled>Back</button>
                <div>
                    <button type="button" class="btn btn-secondary btn-sm me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary btn-sm" id="btnNextStep">Next</button>
                    <button type="button" class="btn btn-success btn-sm d-none" id="btnSaveStructure">Save Structure</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ASSIGN STRUCTURE MODAL -->
<div class="modal fade" id="assignStructureModal" tabindex="-1" aria-labelledby="assignStructureModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-outfit" id="assignStructureModalLabel">Assign Structure to Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="assignForm">
                @csrf
                <input type="hidden" id="assignStructureUuid" name="salary_structure_uuid">
                
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="assignEmployee" class="form-label small fw-medium">Select Employee <span class="text-danger">*</span></label>
                        <select class="form-select" id="assignEmployee" name="employee_uuid" required>
                            <option value="" disabled selected>Choose active employee...</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->uuid }}" data-current-structure="{{ $employee->currentSalary ? $employee->currentSalary->salaryStructure->name : 'None' }}">
                                    {{ $employee->full_name }} ({{ $employee->code }} - {{ $employee->designation->name ?? 'No Designation' }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted mt-1 d-block" id="employeeCurrentStructureInfo" style="font-size: 11px;"></small>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="assignBaseSalary" class="form-label small fw-medium">Basic Salary Amount <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">₹</span>
                                <input type="number" class="form-control font-monospace" id="assignBaseSalary" name="base_salary" required value="45000">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="assignEffectiveFrom" class="form-label small fw-medium">Effective From <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="assignEffectiveFrom" name="effective_from" required value="{{ date('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="assignReason" class="form-label small fw-medium">Revision / Assignment Reason</label>
                        <input type="text" class="form-control" id="assignReason" name="revision_reason" placeholder="e.g. Promotion, Annual Hike, Initial setup">
                    </div>

                    <div class="card smarthr-card border p-3">
                        <h6 class="font-outfit text-dark mb-2 small fw-bold">Projected Monthly Payout</h6>
                        <div class="d-flex justify-content-between align-items-center mb-1 text-muted small">
                            <span>Projected Gross:</span>
                            <span class="font-monospace text-success fw-bold" id="assignGrossText">₹0.00</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-1 text-muted small">
                            <span>Projected Deductions:</span>
                            <span class="font-monospace text-danger fw-bold" id="assignDeductionsText">₹0.00</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-2">
                            <span class="text-dark small fw-bold">Net Monthly Pay:</span>
                            <span class="font-monospace text-primary fw-bold fs-6" id="assignNetText">₹0.00</span>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm" id="btnSubmitAssign">Confirm Assignment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Custom styled cards for structures */
.border-start-primary {
    border-left: 4px solid var(--smarthr-primary) !important;
}
.bg-indigo-subtle {
    background-color: rgba(79, 70, 229, 0.1);
}
.text-indigo {
    color: var(--smarthr-primary) !important;
}

/* Custom interactive steps */
.step-indicator {
    flex: 1;
}
.step-circle {
    border: 2px solid var(--smarthr-border);
    transition: all 0.3s ease;
}
.step-indicator.active .step-circle {
    background-color: var(--smarthr-primary) !important;
    border-color: var(--smarthr-primary) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
}
.step-indicator.completed .step-circle {
    background-color: var(--smarthr-success) !important;
    border-color: var(--smarthr-success) !important;
    color: #ffffff !important;
}

/* Dragging visual cues */
#modalComponentsList tr.ui-sortable-helper {
    background-color: var(--smarthr-bg) !important;
    box-shadow: var(--smarthr-shadow-lg) !important;
    display: table;
}
</style>
@endsection

@push('scripts')
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
$(document).ready(function() {
    // Setup jQuery UI sortable on components list in modal
    $("#modalComponentsList").sortable({
        handle: '.drag-handle',
        placeholder: 'ui-state-highlight',
        axis: 'y',
        containment: 'parent',
        update: function(event, ui) {
            // Live calculate preview if we are on step 3
            if (currentStep === 3) {
                calculateStep3Preview();
            }
        }
    });

    // Handle calc type change in modal rows to toggle the addon symbol (₹ or %)
    $(document).on('change', '.component-calc-type', function() {
        const val = $(this).val();
        const addon = val === 'flat' ? '₹' : '%';
        $(this).closest('tr').find('.component-input-addon').text(addon);
        
        if (currentStep === 3) {
            calculateStep3Preview();
        }
    });

    // Auto update preview on component value typing
    $(document).on('input', '.component-value', function() {
        if (currentStep === 3) {
            calculateStep3Preview();
        }
    });

    // Right Detail Drawer State
    let selectedStructureUuid = null;
    let selectedStructureComponents = [];

    // Format Currency Helper
    function formatINR(val) {
        return '₹' + parseFloat(val).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    // Load details into right panel
    $(document).on('click', '.btn-view-details', function() {
        const uuid = $(this).data('uuid');
        selectedStructureUuid = uuid;

        $.ajax({
            url: `/salary-structures/${uuid}`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    const structure = response.data;
                    selectedStructureComponents = structure.components;

                    $('#emptyDetailState').addClass('d-none');
                    $('#activeDetailState').removeClass('d-none');

                    $('#detailName').text(structure.name);
                    $('#detailCode').text(structure.code);
                    $('#detailDescription').text(structure.description || 'No description.');

                    // Assign buttons/inputs listeners
                    $('#assignStructureUuid').val(structure.uuid);

                    // Compute dynamic detail values
                    calculateDetailPreview();
                } else {
                    showPremiumToast(response.message, 'danger');
                }
            },
            error: function() {
                showPremiumToast('Could not load structure details.', 'danger');
            }
        });
    });

    // Close detail drawer
    $('#closeDetailPanel').on('click', function() {
        $('#emptyDetailState').removeClass('d-none');
        $('#activeDetailState').addClass('d-none');
        selectedStructureUuid = null;
    });

    // Trigger preview when basic salary in right panel changes
    $('#detailPreviewBasicInput').on('input', function() {
        calculateDetailPreview();
    });

    function calculateDetailPreview() {
        const basicAmt = parseFloat($('#detailPreviewBasicInput').val()) || 0;
        $('#previewBaseAmount').text('Basic: ₹' + basicAmt.toLocaleString('en-IN'));

        let gross = 0;
        let deductions = 0;
        let html = '';

        selectedStructureComponents.forEach(function(component) {
            let amount = 0;
            let rule = '';

            if (component.code === 'BASIC') {
                amount = basicAmt;
                rule = 'Basic Salary';
            } else if (component.pivot.percentage || component.calculation_type === 'percentage') {
                const pct = parseFloat(component.pivot.percentage || component.default_amount || 0);
                amount = (basicAmt * pct) / 100;
                rule = `${pct}% of Basic`;
            } else {
                amount = parseFloat(component.pivot.amount || component.default_amount || 0);
                rule = 'Fixed Amount';
            }

            amount = Math.round(amount * 100) / 100;

            if (component.type === 'earning') {
                gross += amount;
            } else {
                deductions += amount;
            }

            const typeBadge = component.type === 'earning' 
                ? '<span class="badge bg-success-subtle text-success" style="font-size: 9px;">EARNING</span>'
                : '<span class="badge bg-danger-subtle text-danger" style="font-size: 9px;">DEDUCTION</span>';

            html += `
                <tr>
                    <td>
                        <span class="text-dark fw-medium">${component.name}</span><br>
                        <small class="text-muted" style="font-size: 10px;">${component.code}</small>
                    </td>
                    <td>${typeBadge}</td>
                    <td class="text-muted">${rule}</td>
                    <td class="text-end fw-bold text-dark">${formatINR(amount)}</td>
                </tr>
            `;
        });

        const net = gross - deductions;

        $('#detailComponentsTable').html(html);
        $('#detailGrossText').text(formatINR(gross));
        $('#detailDeductionsText').text(formatINR(deductions));
        $('#detailNetText').text(formatINR(net));
    }

    // ----------------------------------------------------
    // MULTI-STEP CREATION FORM COORDINATOR
    // ----------------------------------------------------
    let currentStep = 1;

    // Reset Modal on Open
    $('#createStructureModal').on('show.bs.modal', function(e) {
        // Only reset if they click create, check if edit action triggered it
        const triggerButton = $(e.relatedTarget);
        if (!triggerButton.hasClass('btn-edit-structure')) {
            $('#createStructureModalLabel').text('Create Salary Structure');
            $('#structureForm')[0].reset();
            $('#structureUuid').val('');
            $('#structureCode').prop('disabled', false);

            // Enable default elements in components selection
            $('.component-checkbox').prop('checked', false);
            $('#comp-chk-1, [data-code="BASIC"] .component-checkbox').prop('checked', true).prop('disabled', true);
            $('.component-calc-type').val('flat');
            $('.component-value').val(0);
            
            // Populate defaults from seeded data values if available
            @foreach($components as $component)
                @if($component->code !== 'BASIC')
                    const tr = $(`tr[data-id="{{ $component->id }}"]`);
                    tr.find('.component-calc-type').val("{{ $component->calculation_type }}");
                    tr.find('.component-input-addon').text("{{ $component->calculation_type === 'flat' ? '₹' : '%' }}");
                    tr.find('.component-value').val("{{ floatval($component->default_amount) }}");
                @endif
            @endforeach

            goToStep(1);
        }
    });

    // Open Assign structure Modal
    $('#btnAssignStructure').on('click', function() {
        if (!selectedStructureUuid) return;
        $('#assignStructureUuid').val(selectedStructureUuid);
        
        // Match default preview basic amount
        const currentPreviewBasic = $('#detailPreviewBasicInput').val();
        $('#assignBaseSalary').val(currentPreviewBasic);
        calculateAssignPreview();
        
        $('#assignStructureModal').modal('show');
    });

    // Step indicators click
    $('.step-indicator').on('click', function() {
        const step = $(this).data('step');
        if (step < currentStep) {
            goToStep(step);
        } else if (step > currentStep) {
            validateAndNext();
        }
    });

    $('#btnNextStep').on('click', function() {
        validateAndNext();
    });

    $('#btnPrevStep').on('click', function() {
        if (currentStep > 1) {
            goToStep(currentStep - 1);
        }
    });

    function validateAndNext() {
        if (currentStep === 1) {
            if (!$('#structureName').val().trim()) {
                showPremiumToast('Please enter a structure name.', 'warning');
                $('#structureName').focus();
                return;
            }
            goToStep(2);
        } else if (currentStep === 2) {
            // Must have BASIC plus at least one other component selected
            const selectedCount = $('.component-checkbox:checked').length;
            if (selectedCount < 2) {
                showPremiumToast('Please select at least one component in addition to Basic Salary.', 'warning');
                return;
            }
            goToStep(3);
            calculateStep3Preview();
        }
    }

    function goToStep(step) {
        currentStep = step;
        
        // Hide all step sections
        $('.step-section').addClass('d-none');
        $(`#stepSection${step}`).removeClass('d-none');

        // Update indicators
        $('.step-indicator').removeClass('active completed');
        $('.step-indicator').each(function() {
            const indStep = $(this).data('step');
            if (indStep === step) {
                $(this).addClass('active');
            } else if (indStep < step) {
                $(this).addClass('completed');
            }
        });

        // Progress bar width
        const width = ((step - 1) / 2) * 100;
        $('#stepProgressBar').css('width', `${width}%`);

        // Enable / disable buttons
        $('#btnPrevStep').prop('disabled', step === 1);
        
        if (step === 3) {
            $('#btnNextStep').addClass('d-none');
            $('#btnSaveStructure').removeClass('d-none');
        } else {
            $('#btnNextStep').removeClass('d-none');
            $('#btnSaveStructure').addClass('d-none');
        }
    }

    // Step 3 Live Preview Recalculations
    $('#previewBasicInput').on('input', function() {
        calculateStep3Preview();
    });

    function calculateStep3Preview() {
        const basicAmt = parseFloat($('#previewBasicInput').val()) || 0;
        let gross = 0;
        let deductions = 0;
        let html = '';

        // Iterate over table rows in order (to simulate drag and drop sequence!)
        $('#modalComponentsList tr').each(function() {
            const id = $(this).data('id');
            const code = $(this).data('code');
            const type = $(this).data('type');
            const isChecked = $(this).find('.component-checkbox').is(':checked');

            if (!isChecked) return;

            let amount = 0;
            let rule = '';
            
            const calcType = $(this).find('.component-calc-type').val();
            const val = parseFloat($(this).find('.component-value').val()) || 0;

            if (code === 'BASIC') {
                amount = basicAmt;
                rule = 'Basic Salary';
            } else if (calcType === 'percentage') {
                amount = (basicAmt * val) / 100;
                rule = `${val}% of Basic`;
            } else {
                amount = val;
                rule = 'Fixed Amount';
            }

            amount = Math.round(amount * 100) / 100;

            if (type === 'earning') {
                gross += amount;
            } else {
                deductions += amount;
            }

            const typeBadge = type === 'earning' 
                ? '<span class="badge bg-success-subtle text-success">EARNING</span>'
                : '<span class="badge bg-danger-subtle text-danger">DEDUCTION</span>';

            html += `
                <tr>
                    <td><span class="text-dark fw-semibold">${$(this).find('label').contents().first().text().trim()}</span></td>
                    <td><code class="px-2 py-1 bg-light rounded text-primary">${code}</code></td>
                    <td>${typeBadge}</td>
                    <td class="text-muted small">${rule}</td>
                    <td class="text-end fw-bold text-dark">${formatINR(amount)}</td>
                </tr>
            `;
        });

        const net = gross - deductions;

        $('#modalPreviewTable').html(html);
        $('#modalGrossText').text(formatINR(gross));
        $('#modalDeductionsText').text(formatINR(deductions));
        $('#modalNetText').text(formatINR(net));
    }

    // Save Salary Structure
    $('#btnSaveStructure').on('click', function() {
        const uuid = $('#structureUuid').val();
        const url = uuid ? `/salary-structures/${uuid}` : '/salary-structures';
        const type = uuid ? 'PUT' : 'POST';

        // Prepare data package
        const components = [];
        $('#modalComponentsList tr').each(function() {
            const id = $(this).data('id');
            const isChecked = $(this).find('.component-checkbox').is(':checked');

            if (isChecked) {
                components.push({
                    id: id,
                    calculation_type: $(this).find('.component-calc-type').val(),
                    amount: $(this).find('.component-calc-type').val() === 'flat' ? parseFloat($(this).find('.component-value').val()) || 0 : 0,
                    percentage: $(this).find('.component-calc-type').val() === 'percentage' ? parseFloat($(this).find('.component-value').val()) || 0 : null
                });
            }
        });

        const postData = {
            _token: $('input[name="_token"]').val(),
            name: $('#structureName').val(),
            code: $('#structureCode').val(),
            description: $('#structureDescription').val(),
            is_active: $('#structureIsActive').is(':checked') ? 1 : 0,
            components: components
        };

        $.ajax({
            url: url,
            type: type,
            data: postData,
            success: function(response) {
                if (response.success) {
                    showPremiumToast(response.message, 'success');
                    $('#createStructureModal').modal('hide');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showPremiumToast(response.message, 'danger');
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                const message = response?.message || 'Failed to save salary structure.';
                showPremiumToast(message, 'danger');
            }
        });
    });

    // ----------------------------------------------------
    // EDIT STRUCTURE ACTIONS
    // ----------------------------------------------------
    $(document).on('click', '.btn-edit-structure', function() {
        const uuid = $(this).data('uuid');
        $('#createStructureModalLabel').text('Edit Salary Structure');
        
        $.ajax({
            url: `/salary-structures/${uuid}`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    const structure = response.data;
                    
                    $('#structureUuid').val(structure.uuid);
                    $('#structureName').val(structure.name);
                    $('#structureCode').val(structure.code).prop('disabled', true);
                    $('#structureDescription').val(structure.description);
                    $('#structureIsActive').prop('checked', structure.is_active);

                    // Reset form selections
                    $('.component-checkbox').prop('checked', false);
                    $('#comp-chk-1, [data-code="BASIC"] .component-checkbox').prop('checked', true).prop('disabled', true);

                    // Populate structure components
                    structure.components.forEach(function(c) {
                        const tr = $(`tr[data-id="${c.id}"]`);
                        tr.find('.component-checkbox').prop('checked', true);
                        tr.find('.component-calc-type').val(c.pivot.percentage ? 'percentage' : 'flat');
                        tr.find('.component-input-addon').text(c.pivot.percentage ? '%' : '₹');
                        tr.find('.component-value').val(c.pivot.percentage ? floatval(c.pivot.percentage) : floatval(c.pivot.amount));
                        
                        // Move this row to the bottom to respect order
                        $('#modalComponentsList').append(tr);
                    });

                    goToStep(1);
                    $('#createStructureModal').modal('show');
                } else {
                    showPremiumToast(response.message, 'danger');
                }
            },
            error: function() {
                showPremiumToast('Could not fetch structure details.', 'danger');
            }
        });
    });

    function floatval(val) {
        return parseFloat(val) || 0;
    }

    // Delete Structure Action
    $(document).on('click', '.btn-delete-structure', function() {
        const uuid = $(this).data('uuid');
        if (confirm('Are you sure you want to permanently delete this salary structure?')) {
            $.ajax({
                url: `/salary-structures/${uuid}`,
                type: 'DELETE',
                data: {
                    _token: $('input[name="_token"]').val()
                },
                success: function(response) {
                    if (response.success) {
                        showPremiumToast(response.message, 'success');
                        $(`#structure-card-${uuid}`).fadeOut(300, function() {
                            $(this).remove();
                        });
                    } else {
                        showPremiumToast(response.message, 'danger');
                    }
                },
                error: function(xhr) {
                    showPremiumToast(xhr.responseJSON?.message || 'Failed to delete structure.', 'danger');
                }
            });
        }
    });

    // ----------------------------------------------------
    // STRUCTURE ASSIGNMENT TO EMPLOYEE
    // ----------------------------------------------------
    // Update employee current salary information on selection change
    $('#assignEmployee').on('change', function() {
        const opt = $(this).find('option:selected');
        const current = opt.data('current-structure');
        if (current) {
            $('#employeeCurrentStructureInfo').html(`<i class="bi bi-info-circle text-primary"></i> Current package: <strong>${current}</strong> (Assigning will supersede this)`);
        } else {
            $('#employeeCurrentStructureInfo').text('');
        }
    });

    $('#assignBaseSalary').on('input', function() {
        calculateAssignPreview();
    });

    function calculateAssignPreview() {
        const basicAmt = parseFloat($('#assignBaseSalary').val()) || 0;
        let gross = 0;
        let deductions = 0;

        selectedStructureComponents.forEach(function(component) {
            let amount = 0;

            if (component.code === 'BASIC') {
                amount = basicAmt;
            } else if (component.pivot.percentage || component.calculation_type === 'percentage') {
                const pct = parseFloat(component.pivot.percentage || component.default_amount || 0);
                amount = (basicAmt * pct) / 100;
            } else {
                amount = parseFloat(component.pivot.amount || component.default_amount || 0);
            }

            amount = Math.round(amount * 100) / 100;

            if (component.type === 'earning') {
                gross += amount;
            } else {
                deductions += amount;
            }
        });

        const net = gross - deductions;

        $('#assignGrossText').text(formatINR(gross));
        $('#assignDeductionsText').text(formatINR(deductions));
        $('#assignNetText').text(formatINR(net));
    }

    // Submit Assignment
    $('#assignForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: '/salary-structures/assign',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    showPremiumToast(response.message, 'success');
                    $('#assignStructureModal').modal('hide');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showPremiumToast(response.message, 'danger');
                }
            },
            error: function(xhr) {
                showPremiumToast(xhr.responseJSON?.message || 'Assignment failed.', 'danger');
            }
        });
    });
});
</script>
@endpush

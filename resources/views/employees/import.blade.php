@extends('layouts.app')

@section('title', 'Bulk Import Employees')

@section('content')
<div class="container-fluid py-4 directory-wrapper fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gradient font-outfit">Bulk Import Staff</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employees.index') }}" class="text-decoration-none text-muted">Employees</a></li>
                    <li class="breadcrumb-item active text-primary" aria-current="page">Bulk Import</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-2" style="border-radius: var(--smarthr-radius-md); font-weight: 600;">
                <i class="bi bi-arrow-left"></i> Staff Directory
            </a>
        </div>
    </div>

    <!-- Step Indicators -->
    <div class="card smarthr-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center position-relative px-5">
            <div class="position-absolute start-0 end-0 top-50 translate-middle-y bg-light" style="height: 4px; z-index: 1;"></div>
            <div class="position-absolute start-0 end-0 top-50 translate-middle-y bg-primary" id="importProgressBar" style="height: 4px; width: 0%; z-index: 2; transition: all 0.3s ease;"></div>
            
            <div class="step-dot active text-center position-relative" data-step="1" style="z-index: 3;">
                <div class="step-num bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-1 font-outfit shadow-sm" style="width: 36px; height: 36px; font-weight: bold;">1</div>
                <span class="small text-dark fw-medium">Upload CSV File</span>
            </div>
            <div class="step-dot text-center position-relative" data-step="2" style="z-index: 3;">
                <div class="step-num bg-white border text-muted rounded-circle d-flex align-items-center justify-content-center mx-auto mb-1 font-outfit" style="width: 36px; height: 36px; font-weight: bold;">2</div>
                <span class="small text-muted">Map Columns</span>
            </div>
            <div class="step-dot text-center position-relative" data-step="3" style="z-index: 3;">
                <div class="step-num bg-white border text-muted rounded-circle d-flex align-items-center justify-content-center mx-auto mb-1 font-outfit" style="width: 36px; height: 36px; font-weight: bold;">3</div>
                <span class="small text-muted">Review & Import</span>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <!-- STEP 1: UPLOAD FILE -->
            <div class="card smarthr-card p-4 mb-4" id="step1Container">
                <div class="text-center py-5 border border-dashed rounded-3 bg-light-subtle position-relative" id="dropzone">
                    <input type="file" id="csvFileInput" accept=".csv" class="position-absolute top-0 start-0 w-100 h-100 opacity-0" style="cursor: pointer;">
                    
                    <div id="dropzoneDefaultState">
                        <div class="mb-3 text-primary animate-pulse">
                            <i class="bi bi-cloud-arrow-up-fill" style="font-size: 56px;"></i>
                        </div>
                        <h4 class="font-outfit text-dark mb-2">Drag & Drop CSV File</h4>
                        <p class="text-muted small mb-4">Accepts Standard CSV sheets up to 5MB.</p>
                        <button type="button" class="btn btn-primary btn-smarthr px-4">
                            <i class="bi bi-folder2-open me-2"></i>Browse Files
                        </button>
                    </div>

                    <div id="dropzoneSelectedState" class="d-none">
                        <div class="mb-3 text-success">
                            <i class="bi bi-file-earmark-check-fill" style="font-size: 56px;"></i>
                        </div>
                        <h4 class="font-outfit text-dark mb-1" id="selectedFilename">filename.csv</h4>
                        <p class="text-muted small mb-4" id="selectedFilesize">0.00 KB</p>
                        <button type="button" class="btn btn-outline-danger btn-sm" id="btnRemoveFile">
                            <i class="bi bi-x-circle me-1"></i>Remove File
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <a href="{{ route('employees.import.template') }}" class="btn btn-link text-decoration-none small text-primary fw-semibold p-0">
                        <i class="bi bi-download me-1"></i> Download Sample CSV Template
                    </a>
                    <button type="button" class="btn btn-primary btn-smarthr" id="btnGoToStep2" disabled>
                        Map Columns <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 2: MAP COLUMNS -->
            <div class="card smarthr-card p-4 mb-4 d-none" id="step2Container">
                <h5 class="font-outfit text-dark mb-3 border-bottom pb-2">Align CSV Columns with System Fields</h5>
                <p class="text-muted small mb-4">We've auto-mapped columns where the names matched. Please align the rest of the required fields before continuing.</p>

                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th style="width: 45%;">System Field</th>
                                <th style="width: 55%;">Your CSV Column</th>
                            </tr>
                        </thead>
                        <tbody id="mappingTableBody">
                            <!-- Dynamically loaded rows -->
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <button type="button" class="btn btn-light btn-sm" onclick="goToStep(1)">
                        <i class="bi bi-arrow-left me-1"></i> Back
                    </button>
                    <button type="button" class="btn btn-primary btn-smarthr" id="btnGoToStep3">
                        Validate Data <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 3: REVIEW & IMPORT -->
            <div class="card smarthr-card p-4 mb-4 d-none" id="step3Container">
                <h5 class="font-outfit text-dark mb-2">Review Validated Employee Payload</h5>
                <p class="text-muted small mb-4">Inspect records below. Rows with warnings or errors will be skipped automatically during insertion.</p>

                <!-- Processing Loader -->
                <div class="text-center py-5 d-none" id="importProcessLoader">
                    <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h5 class="font-outfit text-dark mb-1">Importing Records...</h5>
                    <p class="text-muted small">Please do not close this window or refresh the page while we write details into the database.</p>
                </div>

                <!-- Preview State -->
                <div id="importPreviewArea">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="bg-success-subtle text-success p-3 rounded border border-success-subtle text-center">
                                <span class="small d-block mb-1">Ready to Onboard</span>
                                <h3 class="font-outfit fw-bold mb-0" id="readyCountText">0</h3>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-danger-subtle text-danger p-3 rounded border border-danger-subtle text-center">
                                <span class="small d-block mb-1">Invalid Records (Skipped)</span>
                                <h3 class="font-outfit fw-bold mb-0" id="errorCountText">0</h3>
                            </div>
                        </div>
                    </div>

                    <h6 class="font-outfit text-dark mb-3">Sample Preview (First 5 Rows)</h6>
                    <div class="table-responsive mb-4" style="max-height: 350px;">
                        <table class="table table-sm table-bordered align-middle text-nowrap">
                            <thead>
                                <tr class="bg-light text-muted small">
                                    <th>Status</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email Address</th>
                                    <th>Emp Code</th>
                                    <th>Department</th>
                                    <th>Designation</th>
                                    <th>Joining Date</th>
                                </tr>
                            </thead>
                            <tbody id="previewTableBody" class="small">
                                <!-- Computed preview row records -->
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <button type="button" class="btn btn-light btn-sm" onclick="goToStep(2)">
                            <i class="bi bi-arrow-left me-1"></i> Back
                        </button>
                        <button type="button" class="btn btn-success btn-smarthr px-4" id="btnConfirmImport">
                            <i class="bi bi-check-circle-fill me-2"></i>Confirm & Import
                        </button>
                    </div>
                </div>

                <!-- SUCCESS STATE -->
                <div class="text-center py-5 d-none" id="importSuccessArea">
                    <div class="mb-4 text-success animate-scale">
                        <i class="bi bi-patch-check-fill" style="font-size: 72px;"></i>
                    </div>
                    <h3 class="font-outfit text-dark mb-2">Import Completed!</h3>
                    <p class="text-muted small mb-4" id="successSummaryText">Successfully imported 0 employees into the company directory.</p>
                    
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('employees.index') }}" class="btn btn-primary btn-smarthr">
                            <i class="bi bi-people-fill me-2"></i>Go to Staff Directory
                        </a>
                        <button type="button" class="btn btn-outline-secondary" onclick="resetImportFlow()">
                            <i class="bi bi-arrow-clockwise me-1"></i>Import Another File
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Dashed drag drop zone styling */
#dropzone {
    border: 2px dashed var(--smarthr-border) !important;
    border-radius: var(--smarthr-radius-lg) !important;
    transition: all 0.25s ease;
}
#dropzone:hover, #dropzone.dragover {
    border-color: var(--smarthr-primary) !important;
    background-color: rgba(79, 70, 229, 0.04) !important;
}

/* Steps visual styling */
.step-dot {
    flex: 1;
}
.step-num {
    border: 2px solid var(--smarthr-border);
    transition: all 0.3s ease;
}
.step-dot.active .step-num {
    background-color: var(--smarthr-primary) !important;
    border-color: var(--smarthr-primary) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
}
.step-dot.completed .step-num {
    background-color: var(--smarthr-success) !important;
    border-color: var(--smarthr-success) !important;
    color: #ffffff !important;
}

.bg-success-subtle {
    background-color: rgba(16, 185, 129, 0.08) !important;
}
.bg-danger-subtle {
    background-color: rgba(239, 68, 68, 0.08) !important;
}

/* Animations */
.animate-pulse {
    animation: pulse 2s infinite ease-in-out;
}
@keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.05); opacity: 0.85; }
}

.animate-scale {
    animation: scaleUp 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
}
@keyframes scaleUp {
    from { transform: scale(0); }
    to { transform: scale(1); }
}
</style>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let currentStep = 1;
    let selectedFile = null;
    let csvHeaders = [];
    let tempFilePath = "";

    // System Fields metadata setup
    const systemFields = [
        { key: 'first_name', name: 'First Name', required: true },
        { key: 'last_name', name: 'Last Name', required: true },
        { key: 'email', name: 'Email Address', required: true },
        { key: 'employee_code', name: 'Employee Code', required: false },
        { key: 'personal_email', name: 'Personal Email', required: false },
        { key: 'phone', name: 'Phone Number', required: false },
        { key: 'date_of_birth', name: 'Date of Birth', required: false },
        { key: 'gender', name: 'Gender', required: false },
        { key: 'department', name: 'Department', required: true },
        { key: 'designation', name: 'Designation', required: true },
        { key: 'joining_date', name: 'Joining Date', required: true },
        { key: 'employment_type', name: 'Employment Type (full_time/intern/etc)', required: false },
        { key: 'employment_status', name: 'Employment Status (active/probation/etc)', required: false },
    ];

    // File Selection Drag & Drop Actions
    const dropzone = $('#dropzone');
    const fileInput = $('#csvFileInput');

    fileInput.on('dragenter dragover', function() {
        dropzone.addClass('dragover');
    });
    fileInput.on('dragleave drop', function() {
        dropzone.removeClass('dragover');
    });

    fileInput.on('change', function(e) {
        const files = e.target.files;
        if (files && files.length > 0) {
            handleFileSelection(files[0]);
        }
    });

    function handleFileSelection(file) {
        if (!file.name.endsWith('.csv')) {
            showPremiumToast('Please upload a valid CSV file.', 'danger');
            return;
        }

        selectedFile = file;
        $('#selectedFilename').text(file.name);
        
        // Calculate file size in KB/MB
        const sizeStr = file.size > 1024 * 1024 
            ? (file.size / (1024 * 1024)).toFixed(2) + ' MB'
            : (file.size / 1024).toFixed(2) + ' KB';
        $('#selectedFilesize').text(sizeStr);

        $('#dropzoneDefaultState').addClass('d-none');
        $('#dropzoneSelectedState').removeClass('d-none');
        $('#btnGoToStep2').prop('disabled', false);
    }

    $('#btnRemoveFile').on('click', function(e) {
        e.stopPropagation();
        selectedFile = null;
        fileInput.val('');
        $('#dropzoneSelectedState').addClass('d-none');
        $('#dropzoneDefaultState').removeClass('d-none');
        $('#btnGoToStep2').prop('disabled', true);
    });

    // Step 1 -> Step 2 Coordinate: Upload and retrieve CSV headers
    $('#btnGoToStep2').on('click', function() {
        if (!selectedFile) return;

        const formData = new FormData();
        formData.append('file', selectedFile);
        formData.append('_token', $('input[name="_token"]').val());

        $.ajax({
            url: '/employees/import/upload',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    csvHeaders = response.headers;
                    tempFilePath = response.temp_file;

                    // Build mapping table
                    buildMappingTable();
                    goToStep(2);
                } else {
                    showPremiumToast(response.message, 'danger');
                }
            },
            error: function(xhr) {
                showPremiumToast(xhr.responseJSON?.message || 'File upload failed.', 'danger');
            }
        });
    });

    function buildMappingTable() {
        let html = '';
        
        systemFields.forEach(function(field) {
            const requiredBadge = field.required ? '<span class="text-danger">*</span>' : '';
            
            // Try to auto-detect matching CSV header (case-insensitive name match)
            let matchedIndex = '';
            for (let i = 0; i < csvHeaders.length; i++) {
                const headerLower = csvHeaders[i].toLowerCase().replace(/[\s\-_]/g, '');
                const fieldLower = field.key.toLowerCase().replace(/[\s\-_]/g, '');
                
                if (headerLower === fieldLower || headerLower.includes(fieldLower) || fieldLower.includes(headerLower)) {
                    matchedIndex = i;
                    break;
                }
            }

            // Create dropdown options
            let options = `<option value="">-- Ignore / Skip Column --</option>`;
            csvHeaders.forEach(function(header, idx) {
                const selected = idx === matchedIndex ? 'selected' : '';
                options += `<option value="${idx}" ${selected}>${header}</option>`;
            });

            html += `
                <tr>
                    <td>
                        <span class="text-dark fw-semibold small">${field.name}</span> ${requiredBadge}
                    </td>
                    <td>
                        <select class="form-select form-select-sm field-mapping-select" data-field="${field.key}" ${field.required ? 'required' : ''}>
                            ${options}
                        </select>
                    </td>
                </tr>
            `;
        });

        $('#mappingTableBody').html(html);
    }

    // Step 2 -> Step 3 Coordinate: Validate data on mapped values
    $('#btnGoToStep3').on('click', function() {
        // Confirm required mappings are completed
        let missingRequired = false;
        const mappings = {};
        
        $('.field-mapping-select').each(function() {
            const field = $(this).data('field');
            const csvIdx = $(this).val();
            const required = $(this).prop('required');

            if (required && csvIdx === '') {
                missingRequired = true;
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }

            mappings[field] = csvIdx;
        });

        if (missingRequired) {
            showPremiumToast('Please map all required fields marked with an asterisk (*).', 'warning');
            return;
        }

        $.ajax({
            url: '/employees/import/map',
            type: 'POST',
            data: {
                _token: $('input[name="_token"]').val(),
                temp_file: tempFilePath,
                mappings: mappings
            },
            success: function(response) {
                if (response.success) {
                    $('#readyCountText').text(response.readyCount);
                    $('#errorCountText').text(response.errorCount);

                    // Build preview table rows
                    buildPreviewTable(response.rows);
                    goToStep(3);
                } else {
                    showPremiumToast(response.message, 'danger');
                }
            },
            error: function(xhr) {
                showPremiumToast(xhr.responseJSON?.message || 'Data validation failed.', 'danger');
            }
        });
    });

    function buildPreviewTable(rows) {
        let html = '';

        rows.forEach(function(row) {
            let badge = '<span class="badge bg-success-subtle text-success">Valid</span>';
            let tooltipStyle = '';
            let trClass = '';

            if (!row.is_valid) {
                const errorStr = row.validation_errors.join(' | ');
                badge = `<span class="badge bg-danger-subtle text-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="${errorStr}"><i class="bi bi-exclamation-triangle"></i> Invalid</span>`;
                trClass = 'table-danger';
            }

            html += `
                <tr class="${trClass}">
                    <td>${badge}</td>
                    <td>${row.first_name || ''}</td>
                    <td>${row.last_name || ''}</td>
                    <td class="font-monospace">${row.email || ''}</td>
                    <td><code>${row.employee_code || 'Auto'}</code></td>
                    <td>${row.department_name || row.department || ''}</td>
                    <td>${row.designation_name || row.designation || ''}</td>
                    <td>${row.joining_date || ''}</td>
                </tr>
            `;
        });

        $('#previewTableBody').html(html);

        // Initialize bootstrap tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // Step 3 -> Final Import coordinating
    $('#btnConfirmImport').on('click', function() {
        $('#importPreviewArea').addClass('d-none');
        $('#importProcessLoader').removeClass('d-none');

        $.ajax({
            url: '/employees/import/process',
            type: 'POST',
            data: {
                _token: $('input[name="_token"]').val(),
                temp_file: tempFilePath
            },
            success: function(response) {
                $('#importProcessLoader').addClass('d-none');
                
                if (response.success) {
                    $('#successSummaryText').text(`Successfully imported ${response.imported_count} employee records. Accounts and temporary profiles have been created successfully.`);
                    $('#importSuccessArea').removeClass('d-none');
                    showPremiumToast(response.message, 'success');
                } else {
                    $('#importPreviewArea').removeClass('d-none');
                    showPremiumToast(response.message, 'danger');
                }
            },
            error: function(xhr) {
                $('#importProcessLoader').addClass('d-none');
                $('#importPreviewArea').removeClass('d-none');
                showPremiumToast(xhr.responseJSON?.message || 'Bulk import failed.', 'danger');
            }
        });
    });

    // Navigation and indicator management
    window.goToStep = function(step) {
        currentStep = step;

        // Hide containers
        $('#step1Container, #step2Container, #step3Container').addClass('d-none');
        $(`#step${step}Container`).removeClass('d-none');

        // Reset progress success views
        if (step !== 3) {
            $('#importPreviewArea').removeClass('d-none');
            $('#importSuccessArea').addClass('d-none');
            $('#importProcessLoader').addClass('d-none');
        }

        // Highlight step indicator
        $('.step-dot').removeClass('active completed');
        $('.step-dot').each(function() {
            const indStep = $(this).data('step');
            if (indStep === step) {
                $(this).addClass('active');
            } else if (indStep < step) {
                $(this).addClass('completed');
            }
        });

        // Update progress bar width
        const width = ((step - 1) / 2) * 100;
        $('#importProgressBar').css('width', `${width}%`);
    };

    window.resetImportFlow = function() {
        selectedFile = null;
        fileInput.val('');
        $('#dropzoneSelectedState').addClass('d-none');
        $('#dropzoneDefaultState').removeClass('d-none');
        $('#btnGoToStep2').prop('disabled', true);
        goToStep(1);
    };
});
</script>
@endpush

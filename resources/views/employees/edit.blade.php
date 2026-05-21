@extends('layouts.app')

@section('title', 'Edit ' . $employee->full_name)

@push('styles')
<style>
    /* Premium card and input stylings */
    .form-card {
        background: var(--smarthr-card-bg);
        border: 1px solid var(--smarthr-border);
        border-radius: var(--smarthr-radius-lg);
        box-shadow: var(--smarthr-shadow-md);
        transition: var(--smarthr-transition);
    }

    .form-card:hover {
        box-shadow: var(--smarthr-shadow-lg);
    }

    .form-section-title {
        font-size: 15.5px;
        font-weight: 700;
        color: var(--smarthr-dark);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Custom File Input Upload Container */
    .avatar-upload-box {
        border: 2px dashed var(--smarthr-border);
        border-radius: var(--smarthr-radius-md);
        padding: 16px;
        background: #f8fafc;
        text-align: center;
        transition: var(--smarthr-transition);
        position: relative;
        cursor: pointer;
    }

    .avatar-upload-box:hover {
        border-color: var(--smarthr-primary);
        background: rgba(79, 70, 229, 0.02);
    }

    .avatar-upload-icon {
        font-size: 28px;
        color: var(--smarthr-text-muted);
        margin-bottom: 4px;
        transition: var(--smarthr-transition);
    }

    .avatar-upload-box:hover .avatar-upload-icon {
        color: var(--smarthr-primary);
        transform: translateY(-2px);
    }
</style>
@endpush

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h1 class="h2 display-font mb-1">Edit Employee Profile</h1>
            <div class="breadcrumb-custom">
                <i class="bi bi-house-door"></i>
                <span>/</span>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <a href="{{ route('employees.index') }}">Employees</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <a href="{{ route('employees.show', $employee->uuid) }}">{{ $employee->employee_code }}</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <span class="text-muted">Edit Details</span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('employees.show', $employee->uuid) }}" class="btn btn-secondary shadow-sm">
                <i class="bi bi-arrow-left"></i> Cancel Edit
            </a>
        </div>
    </div>

    <!-- Form Space -->
    <form action="{{ route('employees.update', $employee->uuid) }}" method="POST" enctype="multipart/form-data">
        @csrf 
        @method('PUT')
        <div class="row g-4">
            <!-- Left Column: Personal info & address (8 cols) -->
            <div class="col-xl-8">
                <!-- Personal Info Card -->
                <div class="form-card p-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-4 border-bottom pb-3">
                        <div class="stat-icon primary" style="width: 38px; height: 38px; font-size: 16px; border-radius: 8px; flex-shrink: 0;">
                            <i class="bi bi-person-fill-gear"></i>
                        </div>
                        <div>
                            <h5 class="form-section-title mb-0">Personal Details</h5>
                            <p class="text-muted mb-0" style="font-size: 12px;">Update biometric and contact parameters.</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="firstNameInput">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" id="firstNameInput" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name', $employee->first_name) }}" required>
                            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="lastNameInput">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" id="lastNameInput" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name', $employee->last_name) }}" required>
                            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="personalEmailInput">Personal Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="personal_email" id="personalEmailInput" class="form-control @error('personal_email') is-invalid @enderror" value="{{ old('personal_email', $employee->personal_email) }}" placeholder="john.doe@gmail.com">
                                @error('personal_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phoneInput">Contact Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="text" name="phone" id="phoneInput" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $employee->phone) }}" placeholder="+91 98765 43210">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="dobInput">Date of Birth</label>
                            <input type="date" name="date_of_birth" id="dobInput" class="form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth', $employee->date_of_birth?->format('Y-m-d')) }}">
                            @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="genderSelect">Gender</label>
                            <select name="gender" id="genderSelect" class="form-select @error('gender') is-invalid @enderror">
                                <option value="">Select Gender</option>
                                @foreach(App\Enums\Gender::cases() as $g)
                                    <option value="{{ $g->value }}" {{ old('gender', $employee->gender?->value) === $g->value ? 'selected' : '' }}>{{ $g->label() }}</option>
                                @endforeach
                            </select>
                            @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="maritalSelect">Marital Status</label>
                            <select name="marital_status" id="maritalSelect" class="form-select @error('marital_status') is-invalid @enderror">
                                <option value="">Select Status</option>
                                @foreach(['single', 'married', 'divorced', 'widowed'] as $ms)
                                    <option value="{{ $ms }}" {{ old('marital_status', $employee->marital_status) === $ms ? 'selected' : '' }}>{{ ucfirst($ms) }}</option>
                                @endforeach
                            </select>
                            @error('marital_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="bloodInput">Blood Group</label>
                            <input type="text" name="blood_group" id="bloodInput" class="form-control @error('blood_group') is-invalid @enderror" value="{{ old('blood_group', $employee->blood_group) }}" placeholder="O+">
                            @error('blood_group')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="nationalityInput">Nationality</label>
                            <input type="text" name="nationality" id="nationalityInput" class="form-control @error('nationality') is-invalid @enderror" value="{{ old('nationality', $employee->nationality ?? 'Indian') }}">
                            @error('nationality')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="nationalIdInput">National ID (Aadhaar)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-card-heading"></i></span>
                                <input type="text" name="national_id" id="nationalIdInput" class="form-control @error('national_id') is-invalid @enderror" value="{{ old('national_id', $employee->national_id) }}" placeholder="12-digit Aadhaar Number">
                                @error('national_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Addresses Card -->
                <div class="form-card p-4">
                    <div class="d-flex align-items-center gap-2 mb-4 border-bottom pb-3">
                        <div class="stat-icon primary" style="width: 38px; height: 38px; font-size: 16px; border-radius: 8px; flex-shrink: 0;">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div>
                            <h5 class="form-section-title mb-0">Address Details</h5>
                            <p class="text-muted mb-0" style="font-size: 12px;">Residential profiling properties.</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="currentAddressInput">Current Address</label>
                            <textarea name="current_address" id="currentAddressInput" class="form-control @error('current_address') is-invalid @enderror" rows="3" placeholder="Flat No, Street, City, ZIP State...">{{ old('current_address', $employee->current_address) }}</textarea>
                            @error('current_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="permanentAddressInput">Permanent Address</label>
                            <textarea name="permanent_address" id="permanentAddressInput" class="form-control @error('permanent_address') is-invalid @enderror" rows="3" placeholder="Same as current address...">{{ old('permanent_address', $employee->permanent_address) }}</textarea>
                            @error('permanent_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Employment details & save triggers (4 cols) -->
            <div class="col-xl-4">
                <!-- Employment Card -->
                <div class="form-card p-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-4 border-bottom pb-3">
                        <div class="stat-icon primary" style="width: 38px; height: 38px; font-size: 16px; border-radius: 8px; flex-shrink: 0;">
                            <i class="bi bi-briefcase-fill"></i>
                        </div>
                        <div>
                            <h5 class="form-section-title mb-0">Employment</h5>
                            <p class="text-muted mb-0" style="font-size: 12px;">Corporate alignment.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="department_id">Department <span class="text-danger">*</span></label>
                        <select name="department_id" id="department_id" class="form-select @error('department_id') is-invalid @enderror" required>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label mb-0" for="designation_id">Designation <span class="text-danger">*</span></label>
                            <span class="spinner-border spinner-border-sm text-indigo d-none" id="designationSpinner" role="status"></span>
                        </div>
                        <select name="designation_id" id="designation_id" class="form-select @error('designation_id') is-invalid @enderror" required>
                            @foreach($designations as $desig)
                                <option value="{{ $desig->id }}" {{ old('designation_id', $employee->designation_id) == $desig->id ? 'selected' : '' }}>{{ $desig->name }}</option>
                            @endforeach
                        </select>
                        @error('designation_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="statusSelect">Contract Status</label>
                        <select name="employment_status" id="statusSelect" class="form-select @error('employment_status') is-invalid @enderror">
                            @foreach(App\Enums\EmploymentStatus::cases() as $es)
                                <option value="{{ $es->value }}" {{ old('employment_status', $employee->employment_status?->value) === $es->value ? 'selected' : '' }}>{{ $es->label() }}</option>
                            @endforeach
                        </select>
                        @error('employment_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="managerSelect">Reporting Manager</label>
                        <select name="reporting_manager_id" id="managerSelect" class="form-select @error('reporting_manager_id') is-invalid @enderror">
                            <option value="">None (Reporting Head)</option>
                            @foreach($managers as $mgr)
                                <option value="{{ $mgr->id }}" {{ old('reporting_manager_id', $employee->reporting_manager_id) == $mgr->id ? 'selected' : '' }}>
                                    {{ $mgr->full_name }} ({{ $mgr->employee_code }})
                                </option>
                            @endforeach
                        </select>
                        @error('reporting_manager_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="joiningDateInput">Joining Date <span class="text-danger">*</span></label>
                        <input type="date" name="joining_date" id="joiningDateInput" class="form-control @error('joining_date') is-invalid @enderror" value="{{ old('joining_date', $employee->joining_date?->format('Y-m-d')) }}" required>
                        @error('joining_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="employmentTypeSelect">Employment Type</label>
                        <select name="employment_type" id="employmentTypeSelect" class="form-select @error('employment_type') is-invalid @enderror">
                            @foreach(App\Enums\EmploymentType::cases() as $et)
                                <option value="{{ $et->value }}" {{ old('employment_type', $employee->employment_type?->value) === $et->value ? 'selected' : '' }}>{{ $et->label() }}</option>
                            @endforeach
                        </select>
                        @error('employment_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-2">
                        <div class="d-flex align-items-center gap-3 mb-3 bg-light p-3 rounded-4 border border-light">
                            <img src="{{ $employee->profile_photo_url }}" alt="Avatar" width="48" height="48" class="rounded-circle border object-fit-cover shadow-sm">
                            <div>
                                <div class="text-muted text-uppercase" style="font-size: 10px; font-weight: 700;">Current Avatar</div>
                                <div class="fw-bold text-dark" style="font-size: 12.5px;">{{ $employee->employee_code }}</div>
                            </div>
                        </div>
                        <label class="form-label">Replace Profile Photo</label>
                        <div class="avatar-upload-box" onclick="document.getElementById('profilePhotoInput').click()">
                            <i class="bi bi-cloud-arrow-up avatar-upload-icon d-block"></i>
                            <span class="text-dark fw-bold d-block" style="font-size: 13px;" id="uploadBoxLabel">Replace Image File</span>
                            <span class="text-muted d-block" style="font-size: 11px;">Max size: 2MB (JPG, PNG, WEBP)</span>
                            <input type="file" name="profile_photo" id="profilePhotoInput" class="form-control d-none @error('profile_photo') is-invalid @enderror" accept="image/*">
                        </div>
                        @error('profile_photo')<div class="invalid-feedback d-block mt-2">{{ $message }}</div>@enderror
                    </div>
                </div>

                <!-- Action buttons -->
                <div class="d-flex flex-column gap-2">
                    <button type="submit" class="btn btn-smarthr py-2.5 shadow-sm">
                        <i class="bi bi-save"></i> Save Changes
                    </button>
                    <a href="{{ route('employees.show', $employee->uuid) }}" class="btn btn-secondary py-2.5">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Filename change trigger on upload box
        $('#profilePhotoInput').on('change', function() {
            const fileName = this.files[0] ? this.files[0].name : "Replace Image File";
            $('#uploadBoxLabel').text(fileName);
        });

        // Load designations based on department change asynchronously
        $('#department_id').on('change', function() {
            const deptId = $(this).val();
            const desigSelect = $('#designation_id');
            const spinner = $('#designationSpinner');

            // Set loading indicators
            desigSelect.html('<option value="">Fetching Designations...</option>');
            spinner.removeClass('d-none');

            if (deptId) {
                $.get(`/api/departments/${deptId}/designations`)
                    .done(function(res) {
                        let html = '<option value="">Select Designation</option>';
                        if (res.success && res.data.length > 0) {
                            res.data.forEach(d => {
                                html += `<option value="${d.id}">${d.name}</option>`;
                            });
                        } else {
                            html = '<option value="">No designations registered in this department</option>';
                        }
                        desigSelect.html(html);
                    })
                    .fail(function() {
                        desigSelect.html('<option value="">Failed to load designations. Try again.</option>');
                        if (window.showToast) {
                            window.showToast("An error occurred while loading designations", "danger");
                        }
                    })
                    .always(function() {
                        spinner.addClass('d-none');
                    });
            } else {
                desigSelect.html('<option value="">Select Designation</option>');
                spinner.addClass('d-none');
            }
        });
    });
</script>
@endpush

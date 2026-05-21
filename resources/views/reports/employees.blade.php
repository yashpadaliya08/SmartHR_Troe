@extends('layouts.app')

@section('title', 'Employee Directory Report')

@section('content')
<div class="fade-in">
    <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h1 class="h2 display-font mb-1">Employee Directory Report</h1>
            <div class="breadcrumb-custom">
                <i class="bi bi-house-door"></i>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <a href="{{ route('reports.index') }}">Reports</a>
                <span class="breadcrumb-separator"><i class="bi bi-chevron-right"></i></span>
                <span class="text-muted">Employees</span>
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('reports.employees', array_merge(request()->query(), ['export' => 'excel'])) }}"
               class="btn btn-sm btn-light border shadow-sm" style="font-size: 13px; font-weight: 600; color: #16a34a;">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
            </a>
            <a href="{{ route('reports.employees', array_merge(request()->query(), ['export' => 'pdf'])) }}"
               class="btn btn-sm btn-light border shadow-sm" style="font-size: 13px; font-weight: 600; color: #dc2626;">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="smarthr-card shadow-sm mb-4">
        <form method="GET" action="{{ route('reports.employees') }}" class="d-flex flex-wrap gap-3 align-items-end">
            <div class="flex-grow-1" style="min-width: 200px;">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select" onchange="this.form.submit()">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="min-width: 180px;">
                <label class="form-label">Status</label>
                <select name="employment_status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    @foreach(App\Enums\EmploymentStatus::cases() as $s)
                        <option value="{{ $s->value }}" {{ request('employment_status') === $s->value ? 'selected' : '' }}>{{ $s->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div style="min-width: 180px;">
                <label class="form-label">Type</label>
                <select name="employment_type" class="form-select" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    @foreach(App\Enums\EmploymentType::cases() as $t)
                        <option value="{{ $t->value }}" {{ request('employment_type') === $t->value ? 'selected' : '' }}>{{ $t->label() }}</option>
                    @endforeach
                </select>
            </div>
            <a href="{{ route('reports.employees') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
            </a>
        </form>
    </div>

    {{-- Results summary --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="text-muted" style="font-size: 13px;">
            Showing <strong>{{ $employees->count() }}</strong> employees
        </div>
    </div>

    {{-- Table --}}
    <div class="table-container">
        <div class="table-responsive">
            <table class="table align-middle" id="employeesReportTable">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Code</th>
                        <th>Department</th>
                        <th>Designation</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Joining Date</th>
                        <th>Phone</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $emp->profile_photo_url }}" alt="{{ $emp->full_name }}"
                                         class="rounded-circle border" width="36" height="36" style="object-fit: cover;">
                                    <div>
                                        <div class="fw-semibold text-dark" style="font-size: 13px;">{{ $emp->full_name }}</div>
                                        <div class="text-muted" style="font-size: 11px;">{{ $emp->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-primary-subtle text-indigo font-monospace fw-bold">{{ $emp->employee_code }}</span></td>
                            <td>{{ $emp->department?->name ?? '—' }}</td>
                            <td>{{ $emp->designation?->name ?? '—' }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $emp->employment_type?->label() ?? '—' }}</span></td>
                            <td>
                                <span class="badge badge-{{ $emp->employment_status?->color() }}-subtle">
                                    {{ $emp->employment_status?->label() ?? '—' }}
                                </span>
                            </td>
                            <td>{{ $emp->joining_date?->format('d M Y') ?? '—' }}</td>
                            <td>{{ $emp->phone ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="bi bi-people"></i></div>
                                    <h5>No employees match the filters</h5>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    if ($('#employeesReportTable tbody tr').length > 5) {
        $('#employeesReportTable').DataTable({
            pageLength: 25,
            dom: 'frtip',
            language: { search: '', searchPlaceholder: 'Search table...' }
        });
    }
});
</script>
@endpush

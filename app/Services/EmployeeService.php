<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmployeeTimeline;
use App\Models\User;
use App\Repositories\EmployeeRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmployeeService
{
    public function __construct(
        protected EmployeeRepository $employeeRepo,
        protected QrCodeService $qrCodeService
    ) {}

    public function paginate(int $perPage = 15, ?string $search = null, array $filters = [])
    {
        return $this->employeeRepo->paginateWithRelations($perPage, $search, $filters);
    }

    public function findByUuid(string $uuid)
    {
        return $this->employeeRepo->getWithFullProfile($uuid);
    }

    public function create(array $data): Employee
    {
        return DB::transaction(function () use ($data) {
            // 1. Create User account
            $user = User::create([
                'name' => trim($data['first_name'] . ' ' . $data['last_name']),
                'email' => $data['email'],
                'password' => Hash::make($data['password'] ?? 'SmartHR@123'),
                'is_active' => true,
            ]);

            // Assign employee role
            $user->assignRole('employee');

            // 2. Generate employee code
            $employeeCode = $this->employeeRepo->getNextEmployeeCode();

            // 3. Generate QR code data
            $qrData = 'SMARTHR-' . $employeeCode . '-' . Str::random(8);

            // 4. Create employee record
            $employee = $this->employeeRepo->create([
                'user_id' => $user->id,
                'employee_code' => $employeeCode,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'personal_email' => $data['personal_email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'gender' => $data['gender'] ?? null,
                'marital_status' => $data['marital_status'] ?? null,
                'blood_group' => $data['blood_group'] ?? null,
                'nationality' => $data['nationality'] ?? 'Indian',
                'national_id' => $data['national_id'] ?? null,
                'department_id' => $data['department_id'],
                'designation_id' => $data['designation_id'],
                'reporting_manager_id' => $data['reporting_manager_id'] ?? null,
                'joining_date' => $data['joining_date'],
                'confirmation_date' => $data['confirmation_date'] ?? null,
                'employment_type' => $data['employment_type'] ?? 'full_time',
                'employment_status' => $data['employment_status'] ?? 'active',
                'current_address' => $data['current_address'] ?? null,
                'permanent_address' => $data['permanent_address'] ?? null,
                'qr_code_data' => $qrData,
            ]);

            // 5. Generate QR code image
            $qrPath = $this->qrCodeService->generateForEmployee($employee);
            $employee->update(['qr_code_path' => $qrPath]);

            // 6. Add timeline entry
            EmployeeTimeline::create([
                'employee_id' => $employee->id,
                'event_type' => 'status_change',
                'title' => 'Employee Onboarded',
                'description' => "Joined as {$employee->designation->name} in {$employee->department->name}",
                'to_value' => 'active',
                'effective_date' => $data['joining_date'],
                'performed_by' => auth()->id(),
            ]);

            return $employee->fresh(['user', 'department', 'designation']);
        });
    }

    public function update(string $uuid, array $data): Employee
    {
        return DB::transaction(function () use ($uuid, $data) {
            $employee = $this->employeeRepo->findByUuidOrFail($uuid);
            $oldDeptId = $employee->department_id;
            $oldDesigId = $employee->designation_id;
            $oldStatus = $employee->employment_status;

            // Update employee
            $this->employeeRepo->update($employee->id, $data);
            $employee->refresh();

            // Update user name
            if (isset($data['first_name']) || isset($data['last_name'])) {
                $employee->user->update([
                    'name' => $employee->full_name,
                ]);
            }

            // Track department change
            if (isset($data['department_id']) && $data['department_id'] != $oldDeptId) {
                $oldDept = \App\Models\Department::find($oldDeptId);
                $newDept = \App\Models\Department::find($data['department_id']);
                EmployeeTimeline::create([
                    'employee_id' => $employee->id,
                    'event_type' => 'department_change',
                    'title' => 'Department Transfer',
                    'from_value' => $oldDept?->name,
                    'to_value' => $newDept?->name,
                    'effective_date' => now(),
                    'performed_by' => auth()->id(),
                ]);
            }

            // Track designation change
            if (isset($data['designation_id']) && $data['designation_id'] != $oldDesigId) {
                $oldDesig = \App\Models\Designation::find($oldDesigId);
                $newDesig = \App\Models\Designation::find($data['designation_id']);
                EmployeeTimeline::create([
                    'employee_id' => $employee->id,
                    'event_type' => 'designation_change',
                    'title' => 'Designation Change',
                    'from_value' => $oldDesig?->name,
                    'to_value' => $newDesig?->name,
                    'effective_date' => now(),
                    'performed_by' => auth()->id(),
                ]);
            }

            // Track status change
            if (isset($data['employment_status']) && $data['employment_status'] != $oldStatus?->value) {
                EmployeeTimeline::create([
                    'employee_id' => $employee->id,
                    'event_type' => 'status_change',
                    'title' => 'Status Changed',
                    'from_value' => $oldStatus?->value,
                    'to_value' => $data['employment_status'],
                    'effective_date' => now(),
                    'performed_by' => auth()->id(),
                ]);
            }

            return $employee->fresh(['user', 'department', 'designation']);
        });
    }

    public function delete(string $uuid): bool
    {
        $employee = $this->employeeRepo->findByUuidOrFail($uuid);
        // Deactivate user account
        $employee->user->update(['is_active' => false]);
        return $this->employeeRepo->delete($employee->id);
    }

    public function getActive()
    {
        return $this->employeeRepo->getActive();
    }

    public function getByDepartment(int $departmentId)
    {
        return $this->employeeRepo->getByDepartment($departmentId);
    }

    public function countByStatus(): array
    {
        return $this->employeeRepo->countByStatus();
    }

    public function countByDepartment(): array
    {
        return $this->employeeRepo->countByDepartment();
    }
}

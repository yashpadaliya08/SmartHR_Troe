<?php

namespace App\Repositories;

use App\Models\Employee;
use App\Enums\EmploymentStatus;

class EmployeeRepository extends BaseRepository
{
    public function __construct(Employee $model)
    {
        parent::__construct($model);
    }

    public function paginateWithRelations(int $perPage = 15, ?string $search = null, array $filters = [])
    {
        $query = $this->model->with(['department', 'designation', 'user', 'reportingManager'])
            ->filter($filters);

        if ($search) {
            $query->search($search);
        }

        return $query->orderBy('first_name')->paginate($perPage);
    }

    public function getActive()
    {
        return $this->model->active()->with('department', 'designation')->orderBy('first_name')->get();
    }

    public function findByEmployeeCode(string $code): ?Employee
    {
        return $this->model->where('employee_code', $code)->first();
    }

    public function findByQrData(string $qrData): ?Employee
    {
        return $this->model->where('qr_code_data', $qrData)->first();
    }

    public function getByDepartment(int $departmentId)
    {
        return $this->model->active()->where('department_id', $departmentId)
            ->with('designation')
            ->orderBy('first_name')
            ->get();
    }

    public function getNextEmployeeCode(): string
    {
        $prefix = config('smarthr.employee_code.prefix', 'TEMP');
        $padding = config('smarthr.employee_code.padding', 4);
        $year = now()->year;

        $lastEmployee = $this->model
            ->where('employee_code', 'LIKE', "{$prefix}-{$year}-%")
            ->orderByDesc('employee_code')
            ->first();

        if ($lastEmployee) {
            $lastNumber = (int) substr($lastEmployee->employee_code, -$padding);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . '-' . $year . '-' . str_pad($nextNumber, $padding, '0', STR_PAD_LEFT);
    }

    public function getWithFullProfile(string $uuid): ?Employee
    {
        return $this->model->where('uuid', $uuid)
            ->with([
                'user', 'department', 'designation', 'reportingManager',
                'bankDetails', 'education', 'experiences',
                'emergencyContacts', 'timeline', 'currentShift.shift',
                'currentSalary.salaryStructure', 'documents.category',
            ])
            ->first();
    }

    public function countByStatus(): array
    {
        return $this->model
            ->selectRaw('employment_status, COUNT(*) as count')
            ->groupBy('employment_status')
            ->pluck('count', 'employment_status')
            ->toArray();
    }

    public function countByDepartment(): array
    {
        return $this->model
            ->active()
            ->selectRaw('department_id, COUNT(*) as count')
            ->groupBy('department_id')
            ->with('department:id,name')
            ->get()
            ->pluck('count', 'department.name')
            ->toArray();
    }
}

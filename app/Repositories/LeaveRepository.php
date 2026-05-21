<?php

namespace App\Repositories;

use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use App\Models\LeaveType;
use App\Enums\LeaveStatus;

class LeaveRepository extends BaseRepository
{
    public function __construct(LeaveRequest $model)
    {
        parent::__construct($model);
    }

    public function paginateWithRelations(int $perPage = 15, ?string $search = null, array $filters = [])
    {
        $query = $this->model->with(['employee', 'leaveType', 'approvedByUser'])
            ->filter($filters);

        if ($search) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                    ->orWhere('last_name', 'LIKE', "%{$search}%")
                    ->orWhere('employee_code', 'LIKE', "%{$search}%");
            });
        }

        return $query->orderByDesc('created_at')->paginate($perPage);
    }

    public function getPendingForApprover(int $approverId)
    {
        return $this->model->pending()
            ->with('employee', 'leaveType')
            ->whereHas('employee', fn($q) => $q->where('reporting_manager_id',
                \App\Models\Employee::where('user_id', $approverId)->value('id')
            ))
            ->orderByDesc('created_at')
            ->get();
    }

    public function getEmployeeLeaveRequests(int $employeeId, ?string $fiscalYear = null)
    {
        $query = $this->model->where('employee_id', $employeeId)
            ->with('leaveType', 'approvedByUser')
            ->orderByDesc('start_date');

        return $query->get();
    }

    public function getBalance(int $employeeId, int $leaveTypeId, string $fiscalYear): ?LeaveBalance
    {
        return LeaveBalance::where('employee_id', $employeeId)
            ->where('leave_type_id', $leaveTypeId)
            ->where('fiscal_year', $fiscalYear)
            ->first();
    }

    public function getAllBalances(int $employeeId, string $fiscalYear)
    {
        return LeaveBalance::where('employee_id', $employeeId)
            ->where('fiscal_year', $fiscalYear)
            ->with('leaveType')
            ->get();
    }

    public function initializeBalances(int $employeeId, string $fiscalYear): void
    {
        $leaveTypes = LeaveType::active()->get();

        foreach ($leaveTypes as $type) {
            LeaveBalance::firstOrCreate(
                [
                    'employee_id' => $employeeId,
                    'leave_type_id' => $type->id,
                    'fiscal_year' => $fiscalYear,
                ],
                [
                    'entitled' => $type->days_per_year,
                    'taken' => 0,
                    'carry_forward' => 0,
                    'adjustment' => 0,
                    'balance' => $type->days_per_year,
                ]
            );
        }
    }

    public function hasOverlap(int $employeeId, string $startDate, string $endDate, ?int $excludeId = null): bool
    {
        $query = $this->model
            ->where('employee_id', $employeeId)
            ->whereIn('status', [LeaveStatus::PENDING->value, LeaveStatus::APPROVED->value])
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q2) use ($startDate, $endDate) {
                        $q2->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}

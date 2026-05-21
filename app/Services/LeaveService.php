<?php

namespace App\Services;

use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\FiscalYear;
use App\Enums\LeaveStatus;
use App\Repositories\LeaveRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LeaveService
{
    public function __construct(
        protected LeaveRepository $leaveRepo
    ) {}

    public function paginate(int $perPage = 15, ?string $search = null, array $filters = [])
    {
        return $this->leaveRepo->paginateWithRelations($perPage, $search, $filters);
    }

    public function getEmployeeLeaves(int $employeeId)
    {
        return $this->leaveRepo->getEmployeeLeaveRequests($employeeId);
    }

    public function getEmployeeBalances(int $employeeId, ?string $fiscalYear = null)
    {
        $fiscalYear = $fiscalYear ?? $this->getCurrentFiscalYear();
        return $this->leaveRepo->getAllBalances($employeeId, $fiscalYear);
    }

    public function applyLeave(array $data): LeaveRequest
    {
        return DB::transaction(function () use ($data) {
            $fiscalYear = $this->getCurrentFiscalYear();

            // Check balance
            $balance = $this->leaveRepo->getBalance(
                $data['employee_id'],
                $data['leave_type_id'],
                $fiscalYear
            );

            if (!$balance || $balance->balance < $data['total_days']) {
                throw new \App\Exceptions\InsufficientLeaveBalanceException(
                    'Insufficient leave balance. Available: ' . ($balance?->balance ?? 0) . ' days'
                );
            }

            // Check overlap
            if ($this->leaveRepo->hasOverlap($data['employee_id'], $data['start_date'], $data['end_date'])) {
                throw new \App\Exceptions\BusinessLogicException(
                    'Leave request overlaps with an existing leave'
                );
            }

            // Create leave request
            $leaveRequest = $this->leaveRepo->create([
                'employee_id' => $data['employee_id'],
                'leave_type_id' => $data['leave_type_id'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'total_days' => $data['total_days'],
                'is_half_day' => $data['is_half_day'] ?? false,
                'half_day_type' => $data['half_day_type'] ?? null,
                'reason' => $data['reason'],
                'status' => LeaveStatus::PENDING->value,
            ]);

            return $leaveRequest->fresh(['employee', 'leaveType']);
        });
    }

    public function approve(string $uuid, int $approverId): LeaveRequest
    {
        return DB::transaction(function () use ($uuid, $approverId) {
            $leaveRequest = $this->leaveRepo->findByUuidOrFail($uuid);

            if ($leaveRequest->status !== LeaveStatus::PENDING) {
                throw new \App\Exceptions\BusinessLogicException('Only pending requests can be approved');
            }

            $leaveRequest->update([
                'status' => LeaveStatus::APPROVED->value,
                'approved_by' => $approverId,
                'approved_at' => now(),
            ]);

            // Deduct from balance
            $fiscalYear = $this->getCurrentFiscalYear();
            $balance = $this->leaveRepo->getBalance(
                $leaveRequest->employee_id,
                $leaveRequest->leave_type_id,
                $fiscalYear
            );

            if ($balance) {
                $balance->taken += $leaveRequest->total_days;
                $balance->recalculate();
            }

            return $leaveRequest->fresh(['employee', 'leaveType']);
        });
    }

    public function reject(string $uuid, int $approverId, string $reason): LeaveRequest
    {
        $leaveRequest = $this->leaveRepo->findByUuidOrFail($uuid);

        if ($leaveRequest->status !== LeaveStatus::PENDING) {
            throw new \App\Exceptions\BusinessLogicException('Only pending requests can be rejected');
        }

        $leaveRequest->update([
            'status' => LeaveStatus::REJECTED->value,
            'approved_by' => $approverId,
            'approved_at' => now(),
            'rejection_reason' => $reason,
        ]);

        return $leaveRequest->fresh(['employee', 'leaveType']);
    }

    public function cancel(string $uuid): LeaveRequest
    {
        return DB::transaction(function () use ($uuid) {
            $leaveRequest = $this->leaveRepo->findByUuidOrFail($uuid);

            if (!in_array($leaveRequest->status, [LeaveStatus::PENDING, LeaveStatus::APPROVED])) {
                throw new \App\Exceptions\BusinessLogicException('This leave request cannot be cancelled');
            }

            // If was approved, restore balance
            if ($leaveRequest->status === LeaveStatus::APPROVED) {
                $fiscalYear = $this->getCurrentFiscalYear();
                $balance = $this->leaveRepo->getBalance(
                    $leaveRequest->employee_id,
                    $leaveRequest->leave_type_id,
                    $fiscalYear
                );

                if ($balance) {
                    $balance->taken = max(0, $balance->taken - $leaveRequest->total_days);
                    $balance->recalculate();
                }
            }

            $leaveRequest->update(['status' => LeaveStatus::CANCELLED->value]);

            return $leaveRequest->fresh();
        });
    }

    public function initializeEmployeeBalances(int $employeeId, ?string $fiscalYear = null): void
    {
        $fiscalYear = $fiscalYear ?? $this->getCurrentFiscalYear();
        $this->leaveRepo->initializeBalances($employeeId, $fiscalYear);
    }

    public function getPendingForApprover(int $userId)
    {
        return $this->leaveRepo->getPendingForApprover($userId);
    }

    public function calculateLeaveDays(string $startDate, string $endDate, bool $isHalfDay = false): float
    {
        if ($isHalfDay) return 0.5;

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $days = 0;

        while ($start->lte($end)) {
            if (!$start->isWeekend()) {
                $days++;
            }
            $start->addDay();
        }

        return $days;
    }

    protected function getCurrentFiscalYear(): string
    {
        $current = FiscalYear::current();
        if ($current) return $current->name;

        $startMonth = config('smarthr.fiscal_year.start_month', 4);
        $now = now();
        $year = $now->month >= $startMonth ? $now->year : $now->year - 1;
        return $year . '-' . ($year + 1);
    }
}

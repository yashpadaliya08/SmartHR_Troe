<?php

namespace App\Repositories;

use App\Models\Payroll;
use App\Models\PayrollItem;
use App\Enums\PayrollStatus;

class PayrollRepository extends BaseRepository
{
    public function __construct(Payroll $model)
    {
        parent::__construct($model);
    }

    public function findByPeriod(int $month, int $year): ?Payroll
    {
        return $this->model->forPeriod($month, $year)->first();
    }

    public function paginateWithStats(int $perPage = 15)
    {
        return $this->model->withCount('items')
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->paginate($perPage);
    }

    public function getPayrollItems(int $payrollId)
    {
        return PayrollItem::where('payroll_id', $payrollId)
            ->with(['employee.department', 'employee.designation', 'components.salaryComponent'])
            ->orderBy('employee_id')
            ->get();
    }

    public function getEmployeePayrollHistory(int $employeeId, int $limit = 12)
    {
        return PayrollItem::where('employee_id', $employeeId)
            ->with('payroll')
            ->whereHas('payroll', fn($q) => $q->whereIn('status', [
                PayrollStatus::LOCKED->value,
                PayrollStatus::DISBURSED->value,
            ]))
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    public function isLocked(int $payrollId): bool
    {
        $payroll = $this->find($payrollId);
        return $payroll && in_array($payroll->status, [PayrollStatus::LOCKED, PayrollStatus::DISBURSED]);
    }
}

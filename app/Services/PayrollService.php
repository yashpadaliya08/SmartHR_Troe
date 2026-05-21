<?php

namespace App\Services;

use App\Models\{Employee, EmployeeSalary, Payroll, PayrollItem, PayrollItemComponent, SalaryComponent, TaxSlab, FiscalYear};
use App\Enums\PayrollStatus;
use App\Repositories\{PayrollRepository, AttendanceRepository};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PayrollService
{
    public function __construct(
        protected PayrollRepository $payrollRepo,
        protected AttendanceRepository $attendanceRepo
    ) {}

    public function paginate(int $perPage = 15)
    {
        return $this->payrollRepo->paginateWithStats($perPage);
    }

    public function findByUuid(string $uuid)
    {
        return $this->payrollRepo->findByUuidOrFail($uuid);
    }

    public function getPayrollItems(int $payrollId)
    {
        return $this->payrollRepo->getPayrollItems($payrollId);
    }

    /**
     * Generate payroll for a month.
     */
    public function generate(int $month, int $year): Payroll
    {
        // Check if already exists
        $existing = $this->payrollRepo->findByPeriod($month, $year);
        if ($existing && in_array($existing->status, [PayrollStatus::LOCKED, PayrollStatus::DISBURSED])) {
            throw new \App\Exceptions\PayrollLockedException("Payroll for {$month}/{$year} is already locked");
        }

        return DB::transaction(function () use ($month, $year, $existing) {
            // Create or update payroll
            $payroll = $existing ?? $this->payrollRepo->create([
                'month' => $month,
                'year' => $year,
                'status' => PayrollStatus::PROCESSING->value,
                'processed_by' => auth()->id(),
            ]);

            if ($existing) {
                $payroll->update(['status' => PayrollStatus::PROCESSING->value]);
                PayrollItem::where('payroll_id', $payroll->id)->delete();
            }

            // Get all active employees with salaries
            $employees = Employee::active()
                ->whereHas('currentSalary')
                ->with(['currentSalary.salaryStructure.components', 'currentSalary.components'])
                ->get();

            $totalGross = 0;
            $totalDeductions = 0;
            $totalNet = 0;

            foreach ($employees as $employee) {
                $item = $this->calculateEmployeePayroll($payroll, $employee, $month, $year);
                $totalGross += $item->gross_salary;
                $totalDeductions += $item->total_deductions;
                $totalNet += $item->net_salary;
            }

            $payroll->update([
                'status' => PayrollStatus::COMPUTED->value,
                'total_employees' => $employees->count(),
                'total_gross' => $totalGross,
                'total_deductions' => $totalDeductions,
                'total_net' => $totalNet,
            ]);

            return $payroll->fresh('items');
        });
    }

    /**
     * Calculate payroll for a single employee.
     */
    protected function calculateEmployeePayroll(Payroll $payroll, Employee $employee, int $month, int $year): PayrollItem
    {
        $salary = $employee->currentSalary;
        $stats = $this->attendanceRepo->getMonthlyStats($employee->id, $month, $year);

        // Calculate working days in month
        $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
        $workingDays = 0;
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = Carbon::createFromDate($year, $month, $d);
            if (!$date->isWeekend()) $workingDays++;
        }

        $presentDays = $stats['present'] + $stats['late'] + ($stats['half_day'] * 0.5);
        $leaveDays = $stats['on_leave'];

        // Calculate earnings
        $grossSalary = 0;
        $totalDeductions = 0;
        $earningComponents = [];
        $deductionComponents = [];

        // Get employee-specific components or fall back to structure
        $components = $salary->components->count() > 0
            ? $salary->components
            : $salary->salaryStructure->components;

        foreach ($components as $component) {
            $amount = $component->pivot->amount ?? $component->default_amount;

            if ($component->calculation_type === 'percentage' && $component->percentage_of) {
                $baseComponent = $components->firstWhere('code', $component->percentage_of);
                $baseAmount = $baseComponent ? ($baseComponent->pivot->amount ?? $baseComponent->default_amount) : $salary->base_salary;
                $amount = ($baseAmount * ($component->pivot->percentage ?? $component->default_amount)) / 100;
            }

            // Pro-rate based on attendance
            if ($workingDays > 0) {
                $amount = round(($amount / $workingDays) * $presentDays, 2);
            }

            if ($component->type === 'earning') {
                $grossSalary += $amount;
                $earningComponents[] = ['component' => $component, 'amount' => $amount];
            } else {
                $totalDeductions += $amount;
                $deductionComponents[] = ['component' => $component, 'amount' => $amount];
            }
        }

        // Calculate tax (simplified)
        $annualIncome = $grossSalary * 12;
        $monthlyTax = $this->calculateMonthlyTax($annualIncome);
        $totalDeductions += $monthlyTax;

        $netSalary = $grossSalary - $totalDeductions;

        // Create payroll item
        $payrollItem = PayrollItem::create([
            'payroll_id' => $payroll->id,
            'employee_id' => $employee->id,
            'working_days' => $workingDays,
            'present_days' => $presentDays,
            'leave_days' => $leaveDays,
            'overtime_hours' => $stats['overtime_hours'],
            'base_salary' => $salary->base_salary,
            'gross_salary' => $grossSalary,
            'total_deductions' => $totalDeductions,
            'net_salary' => $netSalary,
            'tax_amount' => $monthlyTax,
            'status' => 'computed',
        ]);

        // Save component breakdowns
        foreach ($earningComponents as $ec) {
            PayrollItemComponent::create([
                'payroll_item_id' => $payrollItem->id,
                'salary_component_id' => $ec['component']->id,
                'type' => 'earning',
                'amount' => $ec['amount'],
            ]);
        }

        foreach ($deductionComponents as $dc) {
            PayrollItemComponent::create([
                'payroll_item_id' => $payrollItem->id,
                'salary_component_id' => $dc['component']->id,
                'type' => 'deduction',
                'amount' => $dc['amount'],
            ]);
        }

        return $payrollItem;
    }

    /**
     * Calculate monthly tax based on Indian tax slabs.
     */
    protected function calculateMonthlyTax(float $annualIncome): float
    {
        $fiscalYear = FiscalYear::current()?->name ?? (now()->year . '-' . (now()->year + 1));
        $slabs = TaxSlab::active()->forFiscalYear($fiscalYear)->orderBy('min_income')->get();

        if ($slabs->isEmpty()) {
            // Default new regime 2026
            $slabs = collect([
                (object) ['min_income' => 0, 'max_income' => 300000, 'tax_rate' => 0],
                (object) ['min_income' => 300000, 'max_income' => 700000, 'tax_rate' => 5],
                (object) ['min_income' => 700000, 'max_income' => 1000000, 'tax_rate' => 10],
                (object) ['min_income' => 1000000, 'max_income' => 1200000, 'tax_rate' => 15],
                (object) ['min_income' => 1200000, 'max_income' => 1500000, 'tax_rate' => 20],
                (object) ['min_income' => 1500000, 'max_income' => null, 'tax_rate' => 30],
            ]);
        }

        $totalTax = 0;
        $remaining = $annualIncome;

        foreach ($slabs as $slab) {
            if ($remaining <= 0) break;

            $maxIncome = $slab->max_income ?? PHP_FLOAT_MAX;
            $taxable = min($remaining, $maxIncome - $slab->min_income);

            if ($taxable > 0) {
                $totalTax += ($taxable * $slab->tax_rate) / 100;
                $remaining -= $taxable;
            }
        }

        // Add 4% cess
        $totalTax *= 1.04;

        return round($totalTax / 12, 2);
    }

    /**
     * Lock payroll (prevents further edits).
     */
    public function lock(string $uuid): Payroll
    {
        $payroll = $this->payrollRepo->findByUuidOrFail($uuid);

        if (!in_array($payroll->status, [PayrollStatus::COMPUTED, PayrollStatus::REVIEWED])) {
            throw new \App\Exceptions\BusinessLogicException('Payroll must be computed or reviewed before locking');
        }

        $payroll->update([
            'status' => PayrollStatus::LOCKED->value,
            'locked_by' => auth()->id(),
            'locked_at' => now(),
        ]);

        return $payroll->fresh();
    }

    /**
     * Get employee payslip data.
     */
    public function getPayslip(int $employeeId, int $month, int $year): ?PayrollItem
    {
        $payroll = $this->payrollRepo->findByPeriod($month, $year);
        if (!$payroll) return null;

        return PayrollItem::where('payroll_id', $payroll->id)
            ->where('employee_id', $employeeId)
            ->with(['employee.department', 'employee.designation', 'components.salaryComponent', 'payroll'])
            ->first();
    }

    public function getEmployeePayrollHistory(int $employeeId, int $limit = 12)
    {
        return $this->payrollRepo->getEmployeePayrollHistory($employeeId, $limit);
    }
}

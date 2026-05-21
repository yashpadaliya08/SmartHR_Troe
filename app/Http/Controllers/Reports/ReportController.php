<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\PayrollItem;
use App\Models\LeaveBalance;
use App\Models\Department;
use App\Enums\EmploymentStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Reports dashboard.
     */
    public function index()
    {
        $stats = [
            'total_employees'   => Employee::count(),
            'total_departments' => Department::active()->count(),
            'total_payrolls'    => Payroll::count(),
            'pending_leaves'    => \App\Models\LeaveRequest::where('status', 'pending')->count(),
        ];

        return view('reports.index', compact('stats'));
    }

    /**
     * Employee directory report.
     */
    public function employees(Request $request)
    {
        $query = Employee::with(['department', 'designation'])
            ->when($request->department_id, fn($q) => $q->where('department_id', $request->department_id))
            ->when($request->employment_status, fn($q) => $q->where('employment_status', $request->employment_status))
            ->when($request->employment_type, fn($q) => $q->where('employment_type', $request->employment_type))
            ->orderBy('employee_code');

        $employees   = $query->get();
        $departments = Department::active()->orderBy('name')->get();

        // Export
        if ($request->has('export')) {
            return $this->exportEmployees($employees, $request->export);
        }

        return view('reports.employees', compact('employees', 'departments'));
    }

    /**
     * Attendance report (monthly summary per employee).
     */
    public function attendance(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year  = $request->get('year', now()->year);

        $employees   = Employee::active()->with('department')->orderBy('employee_code')->get();
        $departments = Department::active()->orderBy('name')->get();

        // Build summary stats per employee for the selected month
        $summary = [];
        $filteredEmployees = $request->department_id
            ? $employees->where('department_id', $request->department_id)
            : $employees;

        foreach ($filteredEmployees as $emp) {
            $records = Attendance::where('employee_id', $emp->id)
                ->whereMonth('date', $month)
                ->whereYear('date', $year)
                ->get();

            $summary[] = [
                'employee'   => $emp,
                'present'    => $records->where('status', 'present')->count(),
                'absent'     => $records->where('status', 'absent')->count(),
                'late'       => $records->where('status', 'late')->count(),
                'half_day'   => $records->where('status', 'half_day')->count(),
                'on_leave'   => $records->where('status', 'on_leave')->count(),
                'total_days' => $records->count(),
            ];
        }

        // Export
        if ($request->has('export')) {
            return $this->exportAttendance($summary, $month, $year, $request->export);
        }

        return view('reports.attendance', compact('summary', 'departments', 'month', 'year'));
    }

    /**
     * Payroll summary report.
     */
    public function payroll(Request $request)
    {
        $payrolls = Payroll::with(['items.employee.department'])
            ->when($request->year, fn($q) => $q->where('year', $request->year))
            ->orderByDesc('year')->orderByDesc('month')
            ->get();

        // Build aggregated summary per payroll period
        $summary = $payrolls->map(function ($payroll) {
            return [
                'payroll'          => $payroll,
                'total_gross'      => $payroll->items->sum('gross_salary'),
                'total_deductions' => $payroll->items->sum('total_deductions'),
                'total_net'        => $payroll->items->sum('net_salary'),
                'employee_count'   => $payroll->items->count(),
            ];
        });

        // Export
        if ($request->has('export')) {
            return $this->exportPayroll($summary, $request->export);
        }

        $years = Payroll::selectRaw('DISTINCT year')->orderByDesc('year')->pluck('year');

        return view('reports.payroll', compact('summary', 'payrolls', 'years'));
    }

    /**
     * Leave balance report.
     */
    public function leaveBalances(Request $request)
    {
        $employees   = Employee::active()->with(['department', 'leaveBalances.leaveType'])->orderBy('employee_code')->get();
        $departments = Department::active()->orderBy('name')->get();

        if ($request->department_id) {
            $employees = $employees->where('department_id', $request->department_id);
        }

        if ($request->has('export')) {
            return $this->exportLeaveBalances($employees, $request->export);
        }

        return view('reports.leave-balances', compact('employees', 'departments'));
    }

    /*
    |--------------------------------------------------------------------------
    | Export Helpers
    |--------------------------------------------------------------------------
    */

    private function exportEmployees($employees, string $format)
    {
        if ($format === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\EmployeeExport($employees),
                'employees_' . now()->format('Y-m-d') . '.xlsx'
            );
        }

        // PDF export
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.employees', compact('employees'));
        return $pdf->download('employees_' . now()->format('Y-m-d') . '.pdf');
    }

    private function exportAttendance(array $summary, int $month, int $year, string $format)
    {
        if ($format === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\AttendanceExport($summary, $month, $year),
                "attendance_{$year}_{$month}.xlsx"
            );
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.attendance', compact('summary', 'month', 'year'));
        return $pdf->download("attendance_{$year}_{$month}.pdf");
    }

    private function exportPayroll($summary, string $format)
    {
        if ($format === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\PayrollExport($summary),
                'payroll_summary_' . now()->format('Y-m-d') . '.xlsx'
            );
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.payroll', compact('summary'));
        return $pdf->download('payroll_summary_' . now()->format('Y-m-d') . '.pdf');
    }

    private function exportLeaveBalances($employees, string $format)
    {
        if ($format === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\LeaveBalanceExport($employees),
                'leave_balances_' . now()->format('Y-m-d') . '.xlsx'
            );
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.leave-balances', compact('employees'));
        return $pdf->download('leave_balances_' . now()->format('Y-m-d') . '.pdf');
    }
}

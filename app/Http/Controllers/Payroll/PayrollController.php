<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Services\PayrollService;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function __construct(protected PayrollService $payrollService) {}

    public function index(Request $request)
    {
        $payrolls = $this->payrollService->paginate($request->get('per_page', 15));

        if ($request->ajax()) {
            return response()->json(['success' => true, 'data' => $payrolls]);
        }

        return view('payroll.index', compact('payrolls'));
    }

    public function show(string $uuid)
    {
        $payroll = $this->payrollService->findByUuid($uuid);
        $items = $this->payrollService->getPayrollItems($payroll->id);

        return view('payroll.show', compact('payroll', 'items'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020',
        ]);

        try {
            $payroll = $this->payrollService->generate($request->month, $request->year);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Payroll generated for {$payroll->period}",
                    'data' => $payroll,
                ]);
            }

            return redirect()->route('payroll.show', $payroll->uuid)
                ->with('success', "Payroll generated for {$payroll->period}");
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    public function lock(Request $request, string $uuid)
    {
        try {
            $payroll = $this->payrollService->lock($uuid);

            return response()->json([
                'success' => true,
                'message' => "Payroll for {$payroll->period} has been locked",
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function payslip(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer',
        ]);

        $employeeId = $request->employee_id;
        $isOwnPayslip = auth()->user()->employee && auth()->user()->employee->id == $employeeId;
        
        abort_unless(
            auth()->user()->can('manage-payroll') || 
            auth()->user()->can('view-payslip') || 
            $isOwnPayslip, 
            403, 
            'Unauthorized to view this payslip.'
        );

        $payslip = $this->payrollService->getPayslip(
            $employeeId,
            $request->month,
            $request->year
        );

        if (!$payslip) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Payslip not found'], 404);
            }
            return back()->with('error', 'Payslip not found');
        }

        $employee = $payslip->employee;
        $payroll = $payslip->payroll;

        $earnings = $payslip->components->where('type', 'earning')->map(fn($c) => [
            'name' => $c->salaryComponent->name,
            'amount' => (float) $c->amount
        ])->toArray();

        $deductions = $payslip->components->where('type', 'deduction')->map(fn($c) => [
            'name' => $c->salaryComponent->name,
            'amount' => (float) $c->amount
        ])->toArray();

        if ($payslip->tax_amount > 0) {
            $deductions[] = [
                'name' => 'TDS (Income Tax)',
                'amount' => (float) $payslip->tax_amount
            ];
        }

        $grossPay = (float) $payslip->gross_salary;
        $totalDeductions = (float) $payslip->total_deductions;
        $netPay = (float) $payslip->net_salary;

        $daysWorked = (float) $payslip->present_days;
        $paidDays = (float) ($payslip->present_days + $payslip->leave_days);
        $lopDays = (float) max(0, $payslip->working_days - $paidDays);

        return view('payroll.payslip', compact(
            'payslip', 'employee', 'payroll', 'earnings', 'deductions',
            'grossPay', 'totalDeductions', 'netPay', 'daysWorked', 'paidDays', 'lopDays'
        ));
    }

    public function downloadPayslip(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer',
        ]);

        $employeeId = $request->employee_id;
        $isOwnPayslip = auth()->user()->employee && auth()->user()->employee->id == $employeeId;
        
        abort_unless(
            auth()->user()->can('manage-payroll') || 
            auth()->user()->can('view-payslip') || 
            $isOwnPayslip, 
            403, 
            'Unauthorized to download this payslip.'
        );

        $payslip = $this->payrollService->getPayslip(
            $employeeId,
            $request->month,
            $request->year
        );

        if (!$payslip) {
            return back()->with('error', 'Payslip not found');
        }

        $employee = $payslip->employee;
        $payroll = $payslip->payroll;

        $earnings = $payslip->components->where('type', 'earning')->map(fn($c) => [
            'name' => $c->salaryComponent->name,
            'amount' => (float) $c->amount
        ])->toArray();

        $deductions = $payslip->components->where('type', 'deduction')->map(fn($c) => [
            'name' => $c->salaryComponent->name,
            'amount' => (float) $c->amount
        ])->toArray();

        if ($payslip->tax_amount > 0) {
            $deductions[] = [
                'name' => 'TDS (Income Tax)',
                'amount' => (float) $payslip->tax_amount
            ];
        }

        $grossPay = (float) $payslip->gross_salary;
        $totalDeductions = (float) $payslip->total_deductions;
        $netPay = (float) $payslip->net_salary;

        $daysWorked = (float) $payslip->present_days;
        $paidDays = (float) ($payslip->present_days + $payslip->leave_days);
        $lopDays = (float) max(0, $payslip->working_days - $paidDays);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('payroll.payslip_pdf', compact(
            'payslip', 'employee', 'payroll', 'earnings', 'deductions',
            'grossPay', 'totalDeductions', 'netPay', 'daysWorked', 'paidDays', 'lopDays'
        ));

        $fileName = 'payslip_' . strtolower(str_replace(' ', '_', $employee->full_name)) . '_' . $payroll->month . '_' . $payroll->year . '.pdf';
        return $pdf->download($fileName);
    }
}

<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Services\AttendanceService;
use App\Services\EmployeeService;
use App\Services\DepartmentService;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService,
        protected EmployeeService $employeeService,
        protected DepartmentService $departmentService
    ) {}

    public function index(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        $departmentId = $request->get('department_id');

        $attendances = $this->attendanceService->getDailyAttendance($date, $departmentId);
        $departments = $this->departmentService->getAllActive();
        $stats = $this->attendanceService->getTodayStats($departmentId);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $attendances,
                'stats' => $stats,
            ]);
        }

        return view('attendance.index', compact('attendances', 'departments', 'stats', 'date'));
    }

    public function monthly(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $employeeId = $request->get('employee_id');

        $employees = $this->employeeService->getActive();
        $attendances = [];
        $stats = [];

        if ($employeeId) {
            $attendances = $this->attendanceService->getMonthlyAttendance($employeeId, $month, $year);
            $stats = $this->attendanceService->getMonthlyStats($employeeId, $month, $year);
        }

        return view('attendance.monthly', compact('employees', 'attendances', 'stats', 'month', 'year', 'employeeId'));
    }

    public function manualEntry(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in' => 'nullable|date_format:Y-m-d H:i:s',
            'check_out' => 'nullable|date_format:Y-m-d H:i:s|after:check_in',
            'status' => 'required|in:present,absent,half_day,late,on_leave,holiday,weekend',
            'notes' => 'nullable|string|max:500',
        ]);

        $attendance = $this->attendanceService->manualEntry($request->all());

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Attendance recorded successfully',
                'data' => $attendance,
            ]);
        }

        return back()->with('success', 'Attendance recorded successfully');
    }
}

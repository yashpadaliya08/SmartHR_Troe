<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\EmployeeService;
use App\Services\AttendanceService;
use App\Services\LeaveService;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Employee;

class DashboardController extends Controller
{
    public function __construct(
        protected EmployeeService $employeeService,
        protected AttendanceService $attendanceService,
        protected LeaveService $leaveService
    ) {}

    public function index()
    {
        $user = auth()->user();

        $data = [
            'totalEmployees' => Employee::active()->count(),
            'totalDepartments' => \App\Models\Department::active()->count(),
            'attendanceToday' => $this->attendanceService->getTodayStats(),
            'pendingLeaves' => LeaveRequest::pending()->count(),
            'employeesByDepartment' => $this->employeeService->countByDepartment(),
            'employeesByStatus' => $this->employeeService->countByStatus(),
            'recentActivities' => \App\Models\AuditLog::with('user')
                ->latest()
                ->limit(10)
                ->get(),
            'upcomingHolidays' => \App\Models\Holiday::upcoming()->limit(5)->get(),
        ];

        // If employee, add personal data
        if ($user->employee) {
            $employee = $user->employee;
            $data['myAttendance'] = $this->attendanceService->getMonthlyStats(
                $employee->id, now()->month, now()->year
            );
            $data['myLeaveBalances'] = $this->leaveService->getEmployeeBalances($employee->id)
                ->load('leaveType');
            $data['myTodayAttendance'] = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', today())
                ->first();
            $data['myRecentLeaves'] = LeaveRequest::where('employee_id', $employee->id)
                ->with('leaveType')
                ->latest()
                ->limit(3)
                ->get();
        }

        return view('dashboard', $data);
    }
}

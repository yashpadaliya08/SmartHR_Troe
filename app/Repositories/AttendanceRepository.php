<?php

namespace App\Repositories;

use App\Models\Attendance;
use App\Models\AttendanceLog;
use Carbon\Carbon;

class AttendanceRepository extends BaseRepository
{
    public function __construct(Attendance $model)
    {
        parent::__construct($model);
    }

    public function findByEmployeeAndDate(int $employeeId, string $date): ?Attendance
    {
        return $this->model->where('employee_id', $employeeId)
            ->whereDate('date', $date)
            ->first();
    }

    public function getMonthlyAttendance(int $employeeId, int $month, int $year)
    {
        return $this->model->forEmployee($employeeId)
            ->forMonth($month, $year)
            ->orderBy('date')
            ->get();
    }

    public function getDailyAttendance(string $date, ?int $departmentId = null)
    {
        $query = $this->model->with('employee.department', 'employee.designation')
            ->forDate($date);

        if ($departmentId) {
            $query->whereHas('employee', fn($q) => $q->where('department_id', $departmentId));
        }

        return $query->orderBy('check_in')->get();
    }

    public function getLastLog(int $employeeId): ?AttendanceLog
    {
        return AttendanceLog::where('employee_id', $employeeId)
            ->orderByDesc('scanned_at')
            ->first();
    }

    public function createLog(array $data): AttendanceLog
    {
        return AttendanceLog::create($data);
    }

    public function getMonthlyStats(int $employeeId, int $month, int $year): array
    {
        $attendances = $this->getMonthlyAttendance($employeeId, $month, $year);

        return [
            'present' => $attendances->where('status', 'present')->count(),
            'absent' => $attendances->where('status', 'absent')->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'half_day' => $attendances->where('status', 'half_day')->count(),
            'on_leave' => $attendances->where('status', 'on_leave')->count(),
            'total_hours' => $attendances->sum('total_hours'),
            'overtime_hours' => $attendances->sum('overtime_hours'),
        ];
    }

    public function getTodayStats(?int $departmentId = null): array
    {
        $query = $this->model->forDate(now()->toDateString());

        if ($departmentId) {
            $query->whereHas('employee', fn($q) => $q->where('department_id', $departmentId));
        }

        $attendances = $query->get();

        return [
            'present' => $attendances->whereIn('status', ['present', 'late'])->count(),
            'absent' => $attendances->where('status', 'absent')->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'on_leave' => $attendances->where('status', 'on_leave')->count(),
        ];
    }
}

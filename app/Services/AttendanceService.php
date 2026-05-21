<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeShift;
use App\Enums\AttendanceStatus;
use App\Repositories\AttendanceRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    public function __construct(
        protected AttendanceRepository $attendanceRepo,
        protected QrCodeService $qrCodeService
    ) {}

    /**
     * Process QR scan for attendance.
     */
    public function processQrScan(string $qrData, ?string $ipAddress = null): array
    {
        $employee = $this->qrCodeService->validateQrData($qrData);

        if (!$employee) {
            return ['success' => false, 'message' => 'Invalid QR code or inactive employee'];
        }

        // Check cooldown (prevent duplicate scans)
        $cooldown = config('smarthr.attendance.qr_cooldown_seconds', 30);
        $lastLog = $this->attendanceRepo->getLastLog($employee->id);

        if ($lastLog && $lastLog->scanned_at->diffInSeconds(now()) < $cooldown) {
            return [
                'success' => false,
                'message' => 'Please wait ' . $cooldown . ' seconds between scans',
                'employee' => $employee,
            ];
        }

        return DB::transaction(function () use ($employee, $ipAddress) {
            $today = now()->toDateString();
            $attendance = $this->attendanceRepo->findByEmployeeAndDate($employee->id, $today);

            if (!$attendance) {
                // First scan of the day → Check In
                return $this->checkIn($employee, $ipAddress);
            } elseif (!$attendance->check_out) {
                // Already checked in, no check out → Check Out
                return $this->checkOut($employee, $attendance, $ipAddress);
            } else {
                // Already checked in and out → Update check out
                return $this->checkOut($employee, $attendance, $ipAddress);
            }
        });
    }

    /**
     * Mark check-in.
     */
    protected function checkIn(Employee $employee, ?string $ipAddress): array
    {
        $now = now();
        $shift = $this->getActiveShift($employee);

        // Determine if late
        $lateMinutes = 0;
        $status = AttendanceStatus::PRESENT;

        if ($shift) {
            $shiftStart = Carbon::parse($now->toDateString() . ' ' . $shift->shift->start_time);
            $grace = $shift->shift->grace_period ?? 0;
            $shiftStartWithGrace = $shiftStart->copy()->addMinutes($grace);

            if ($now->gt($shiftStartWithGrace)) {
                $lateMinutes = $now->diffInMinutes($shiftStart);
                if ($lateMinutes > config('smarthr.attendance.late_threshold_minutes', 15)) {
                    $status = AttendanceStatus::LATE;
                }
            }
        }

        // Create attendance record
        $attendance = $this->attendanceRepo->create([
            'employee_id' => $employee->id,
            'date' => $now->toDateString(),
            'check_in' => $now,
            'check_in_ip' => $ipAddress,
            'status' => $status->value,
            'source' => 'qr_scan',
            'late_minutes' => $lateMinutes,
        ]);

        // Create log
        $this->attendanceRepo->createLog([
            'employee_id' => $employee->id,
            'scanned_at' => $now,
            'scan_type' => 'check_in',
            'source' => 'qr_scan',
            'ip_address' => $ipAddress,
            'qr_data' => $employee->qr_code_data,
        ]);

        return [
            'success' => true,
            'type' => 'check_in',
            'message' => "Welcome, {$employee->full_name}! Checked in at {$now->format('h:i A')}",
            'employee' => $employee,
            'attendance' => $attendance,
            'late_minutes' => $lateMinutes,
        ];
    }

    /**
     * Mark check-out.
     */
    protected function checkOut(Employee $employee, Attendance $attendance, ?string $ipAddress): array
    {
        $now = now();

        // Calculate total hours
        $checkIn = Carbon::parse($attendance->check_in);
        $totalHours = round($checkIn->diffInMinutes($now) / 60, 2);

        // Calculate overtime
        $standardHours = config('smarthr.attendance.standard_hours', 8);
        $overtimeHours = max(0, $totalHours - $standardHours);

        // Check early departure
        $earlyDepartureMinutes = 0;
        $shift = $this->getActiveShift($employee);
        if ($shift) {
            $shiftEnd = Carbon::parse($now->toDateString() . ' ' . $shift->shift->end_time);
            if ($shift->shift->is_night_shift && $shiftEnd->lt(Carbon::parse($now->toDateString() . ' ' . $shift->shift->start_time))) {
                $shiftEnd->addDay();
            }
            if ($now->lt($shiftEnd)) {
                $earlyDepartureMinutes = $now->diffInMinutes($shiftEnd);
            }
        }

        $attendance->update([
            'check_out' => $now,
            'check_out_ip' => $ipAddress,
            'total_hours' => $totalHours,
            'overtime_hours' => $overtimeHours,
            'early_departure_minutes' => $earlyDepartureMinutes,
        ]);

        // Create log
        $this->attendanceRepo->createLog([
            'employee_id' => $employee->id,
            'scanned_at' => $now,
            'scan_type' => 'check_out',
            'source' => 'qr_scan',
            'ip_address' => $ipAddress,
            'qr_data' => $employee->qr_code_data,
        ]);

        return [
            'success' => true,
            'type' => 'check_out',
            'message' => "Goodbye, {$employee->full_name}! Checked out at {$now->format('h:i A')}. Worked {$totalHours} hours.",
            'employee' => $employee,
            'attendance' => $attendance->fresh(),
            'total_hours' => $totalHours,
        ];
    }

    /**
     * Manual attendance entry (HR override).
     */
    public function manualEntry(array $data): Attendance
    {
        return DB::transaction(function () use ($data) {
            $existing = $this->attendanceRepo->findByEmployeeAndDate(
                $data['employee_id'],
                $data['date']
            );

            if ($existing) {
                $this->attendanceRepo->update($existing->id, array_merge($data, ['source' => 'manual']));
                return $existing->fresh();
            }

            return $this->attendanceRepo->create(array_merge($data, [
                'source' => 'manual',
                'approved_by' => auth()->id(),
            ]));
        });
    }

    public function getMonthlyAttendance(int $employeeId, int $month, int $year)
    {
        return $this->attendanceRepo->getMonthlyAttendance($employeeId, $month, $year);
    }

    public function getDailyAttendance(string $date, ?int $departmentId = null)
    {
        return $this->attendanceRepo->getDailyAttendance($date, $departmentId);
    }

    public function getMonthlyStats(int $employeeId, int $month, int $year): array
    {
        return $this->attendanceRepo->getMonthlyStats($employeeId, $month, $year);
    }

    public function getTodayStats(?int $departmentId = null): array
    {
        return $this->attendanceRepo->getTodayStats($departmentId);
    }

    protected function getActiveShift(Employee $employee): ?EmployeeShift
    {
        return EmployeeShift::where('employee_id', $employee->id)
            ->where('is_active', true)
            ->with('shift')
            ->first();
    }
}

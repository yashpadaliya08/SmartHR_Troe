<?php

namespace App\Services;

use App\Repositories\ShiftRepository;
use App\Models\Shift;
use App\Models\Employee;
use App\Models\EmployeeShift;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShiftService
{
    public function __construct(protected ShiftRepository $shiftRepo)
    {}

    public function getWithEmployeeCounts()
    {
        return $this->shiftRepo->getWithEmployeeCounts();
    }

    public function getAllActive()
    {
        return Shift::active()->get();
    }

    public function create(array $data): Shift
    {
        // Auto-generate unique code if not provided
        if (empty($data['code'])) {
            $data['code'] = 'SHIFT-' . strtoupper(Str::random(5));
        }

        // If flexible is checked, default timings
        if (!empty($data['is_flexible'])) {
            $data['start_time'] = '00:00:00';
            $data['end_time'] = '00:00:00';
        }

        $data['is_night_shift'] = !empty($data['is_night_shift']);
        $data['is_active'] = $data['is_active'] ?? true;

        return $this->shiftRepo->create($data);
    }

    public function update(string $uuid, array $data): Shift
    {
        $shift = $this->shiftRepo->findByUuidOrFail($uuid);

        if (!empty($data['is_flexible'])) {
            $data['start_time'] = '00:00:00';
            $data['end_time'] = '00:00:00';
        }

        $data['is_night_shift'] = !empty($data['is_night_shift']);
        
        $shift->update($data);
        return $shift->fresh();
    }

    public function delete(string $uuid): bool
    {
        $shift = $this->shiftRepo->findByUuidOrFail($uuid);
        return $shift->delete();
    }

    /**
     * Assign a shift to an employee.
     */
    public function assignEmployee(string $employeeUuid, string $shiftUuid, array $pivotData): EmployeeShift
    {
        return DB::transaction(function () use ($employeeUuid, $shiftUuid, $pivotData) {
            $employee = Employee::where('uuid', $employeeUuid)->firstOrFail();
            $shift = $this->shiftRepo->findByUuidOrFail($shiftUuid);

            // Deactivate existing shifts for this employee
            EmployeeShift::where('employee_id', $employee->id)
                ->where('is_active', true)
                ->update(['is_active' => false, 'end_date' => now()->subDay()->toDateString()]);

            // Create new pivot assignment
            return EmployeeShift::create([
                'uuid' => Str::uuid()->toString(),
                'employee_id' => $employee->id,
                'shift_id' => $shift->id,
                'start_date' => $pivotData['start_date'] ?? now()->toDateString(),
                'is_active' => true,
            ]);
        });
    }
}

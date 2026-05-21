<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Services\ShiftService;
use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function __construct(protected ShiftService $shiftService)
    {}

    /**
     * Display shift management dashboard.
     */
    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('manage-shifts') || auth()->user()->can('view-shifts'), 403, 'Unauthorized.');

        $shifts = $this->shiftService->getWithEmployeeCounts();
        $departments = Department::active()->orderBy('name')->get();

        // Query active employees for assignment and list
        $employeeQuery = Employee::active()
            ->with(['department', 'currentShift.shift'])
            ->orderBy('first_name');

        if ($request->filled('department_id')) {
            $employeeQuery->where('department_id', $request->department_id);
        }

        $employees = $employeeQuery->get();
        $activeShifts = $this->shiftService->getAllActive();

        return view('shifts.index', compact('shifts', 'employees', 'departments', 'activeShifts'));
    }

    /**
     * Store a new shift.
     */
    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('manage-shifts'), 403, 'Unauthorized.');

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:shifts,code',
            'start_time' => 'required_without:is_flexible|nullable|string',
            'end_time' => 'required_without:is_flexible|nullable|string',
            'grace_period' => 'nullable|integer|min:0',
            'break_duration' => 'nullable|integer|min:0',
            'is_night_shift' => 'nullable|boolean',
            'is_flexible' => 'nullable|boolean',
        ]);

        try {
            $shift = $this->shiftService->create($request->all());

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Shift '{$shift->name}' created successfully.",
                    'data' => $shift
                ]);
            }

            return back()->with('success', "Shift '{$shift->name}' created successfully.");
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 422);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update an existing shift.
     */
    public function update(Request $request, string $uuid)
    {
        abort_unless(auth()->user()->can('manage-shifts'), 403, 'Unauthorized.');

        $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required_without:is_flexible|nullable|string',
            'end_time' => 'required_without:is_flexible|nullable|string',
            'grace_period' => 'nullable|integer|min:0',
            'break_duration' => 'nullable|integer|min:0',
            'is_night_shift' => 'nullable|boolean',
            'is_flexible' => 'nullable|boolean',
        ]);

        try {
            $shift = $this->shiftService->update($uuid, $request->all());

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Shift '{$shift->name}' updated successfully.",
                    'data' => $shift
                ]);
            }

            return back()->with('success', "Shift '{$shift->name}' updated successfully.");
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 422);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete a shift.
     */
    public function destroy(string $uuid, Request $request)
    {
        abort_unless(auth()->user()->can('manage-shifts'), 403, 'Unauthorized.');

        try {
            $this->shiftService->delete($uuid);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Shift has been deleted successfully.'
                ]);
            }

            return back()->with('success', 'Shift has been deleted successfully.');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 422);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Assign shift to employee pivot.
     */
    public function assign(Request $request, string $employeeUuid)
    {
        abort_unless(auth()->user()->can('manage-shifts'), 403, 'Unauthorized.');

        $request->validate([
            'shift_uuid' => 'required|exists:shifts,uuid',
            'start_date' => 'required|date',
        ]);

        try {
            $assignment = $this->shiftService->assignEmployee(
                $employeeUuid,
                $request->shift_uuid,
                ['start_date' => $request->start_date]
            );

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Shift assigned successfully.',
                    'data' => $assignment
                ]);
            }

            return back()->with('success', 'Shift assigned successfully.');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 422);
            }
            return back()->with('error', $e->getMessage());
        }
    }
}

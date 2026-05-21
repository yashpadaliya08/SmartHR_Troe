<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leave\StoreLeaveRequestRequest;
use App\Services\LeaveService;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function __construct(protected LeaveService $leaveService) {}

    public function index(Request $request)
    {
        $leaves = $this->leaveService->paginate(
            perPage: $request->get('per_page', 15),
            search: $request->get('search'),
            filters: $request->only(['status', 'employee_id', 'leave_type_id'])
        );

        $leaveTypes = \App\Models\LeaveType::active()->get();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'data' => $leaves]);
        }

        return view('leaves.index', compact('leaves', 'leaveTypes'));
    }

    public function create()
    {
        $leaveTypes = \App\Models\LeaveType::active()->get();
        $employee = auth()->user()->employee;
        $balances = $employee ? $this->leaveService->getEmployeeBalances($employee->id) : collect();

        return view('leaves.create', compact('leaveTypes', 'balances'));
    }

    public function store(StoreLeaveRequestRequest $request)
    {
        try {
            $leaveRequest = $this->leaveService->applyLeave($request->validated());

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Leave request submitted successfully',
                    'data' => $leaveRequest,
                ]);
            }

            return redirect()->route('leaves.index')
                ->with('success', 'Leave request submitted successfully');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function approve(Request $request, string $uuid)
    {
        try {
            $leaveRequest = $this->leaveService->approve($uuid, auth()->id());

            return response()->json([
                'success' => true,
                'message' => 'Leave request approved',
                'data' => $leaveRequest,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function reject(Request $request, string $uuid)
    {
        $request->validate(['rejection_reason' => 'required|string|max:500']);

        try {
            $leaveRequest = $this->leaveService->reject($uuid, auth()->id(), $request->rejection_reason);

            return response()->json([
                'success' => true,
                'message' => 'Leave request rejected',
                'data' => $leaveRequest,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function cancel(string $uuid)
    {
        try {
            $leaveRequest = $this->leaveService->cancel($uuid);

            return response()->json([
                'success' => true,
                'message' => 'Leave request cancelled',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function calculateDays(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_half_day' => 'boolean',
        ]);

        $days = $this->leaveService->calculateLeaveDays(
            $request->start_date,
            $request->end_date,
            $request->boolean('is_half_day')
        );

        return response()->json(['success' => true, 'days' => $days]);
    }
}

<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use App\Services\HolidayService;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    public function __construct(protected HolidayService $holidayService)
    {}

    /**
     * Display a listing of the holidays.
     */
    public function index(Request $request)
    {
        $year = (int) $request->get('year', now()->year);
        $years = $this->holidayService->getAvailableYears();

        // Make sure selected year is in years list or prepend it
        if (!in_array($year, $years)) {
            array_unshift($years, $year);
        }

        $holidays = $this->holidayService->getForYear($year);

        return view('holidays.index', compact('holidays', 'year', 'years'));
    }

    /**
     * Store a newly created holiday.
     */
    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('manage-holidays'), 403, 'Unauthorized operation.');

        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'type' => 'required|in:national,restricted,optional',
            'description' => 'nullable|string',
            'is_recurring' => 'nullable|boolean',
        ]);

        try {
            $holiday = $this->holidayService->create($request->all());

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Holiday '{$holiday->name}' has been added successfully.",
                    'data' => $holiday
                ]);
            }

            return back()->with('success', "Holiday '{$holiday->name}' has been added successfully.");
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
     * Remove the specified holiday.
     */
    public function destroy(string $uuid, Request $request)
    {
        abort_unless(auth()->user()->can('manage-holidays'), 403, 'Unauthorized operation.');

        try {
            $this->holidayService->delete($uuid);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Holiday has been deleted successfully.'
                ]);
            }

            return back()->with('success', 'Holiday has been deleted successfully.');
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

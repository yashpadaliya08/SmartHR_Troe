<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IdCardController extends Controller
{
    /**
     * Display the ID card browser page with employee listing.
     */
    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('view-employees'), 403);

        $query = Employee::with(['department', 'designation', 'user'])
            ->active()
            ->orderBy('first_name');

        // Department filter
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Designation filter
        if ($request->filled('designation_id')) {
            $query->where('designation_id', $request->designation_id);
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $employees = $query->paginate($request->get('per_page', 20));
        $departments = Department::orderBy('name')->get();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data'    => $employees,
            ]);
        }

        return view('employees.id-card.index', compact('employees', 'departments'));
    }

    /**
     * Show a single employee's ID card preview.
     */
    public function show(string $uuid)
    {
        abort_unless(auth()->user()->can('view-employees'), 403);

        $employee = Employee::where('uuid', $uuid)
            ->with(['department', 'designation', 'user', 'emergencyContacts'])
            ->firstOrFail();

        // Build the QR code image URL for the card
        $qrCodeUrl = null;
        if ($employee->qr_code_path && Storage::disk('public')->exists($employee->qr_code_path)) {
            $qrCodeUrl = asset('storage/' . $employee->qr_code_path);
        }

        return view('employees.id-card.show', compact('employee', 'qrCodeUrl'));
    }

    /**
     * Download a single employee's ID card as a PDF badge.
     */
    public function download(Request $request, string $uuid)
    {
        abort_unless(auth()->user()->can('view-employees'), 403);

        $employee = Employee::where('uuid', $uuid)
            ->with(['department', 'designation', 'user', 'emergencyContacts'])
            ->firstOrFail();

        $qrCodeUrl = null;
        if ($employee->qr_code_path && Storage::disk('public')->exists($employee->qr_code_path)) {
            $qrCodeUrl = asset('storage/' . $employee->qr_code_path);
        }

        // Load a single-badge PDF view at CR-80 dimensions (85.6mm x 54mm)
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('employees.id-card.pdf', [
            'employees'  => collect([$employee]),
            'qrCodeUrls' => [$employee->id => $qrCodeUrl],
            'single'     => true,
        ]);

        $pdf->setPaper([0, 0, 242.65, 153.07], 'landscape'); // CR-80 in points (85.6mm x 54mm)

        $fileName = 'id_card_' . strtolower(str_replace(' ', '_', $employee->full_name)) . '.pdf';

        return $pdf->stream($fileName);
    }

    /**
     * Bulk download ID cards for selected employees as a printable PDF sheet.
     */
    public function bulkDownload(Request $request)
    {
        abort_unless(auth()->user()->can('view-employees'), 403);

        $request->validate([
            'employee_uuids'   => 'required|array|min:1',
            'employee_uuids.*' => 'string|exists:employees,uuid',
        ]);

        $employees = Employee::whereIn('uuid', $request->employee_uuids)
            ->with(['department', 'designation', 'user', 'emergencyContacts'])
            ->orderBy('first_name')
            ->get();

        if ($employees->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No employees found for the selected IDs.',
            ], 422);
        }

        // Build QR URLs map
        $qrCodeUrls = [];
        foreach ($employees as $emp) {
            $qrCodeUrls[$emp->id] = null;
            if ($emp->qr_code_path && Storage::disk('public')->exists($emp->qr_code_path)) {
                $qrCodeUrls[$emp->id] = asset('storage/' . $emp->qr_code_path);
            }
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('employees.id-card.pdf', [
            'employees'  => $employees,
            'qrCodeUrls' => $qrCodeUrls,
            'single'     => false,
        ]);

        // A4 for bulk sheets
        $pdf->setPaper('a4', 'portrait');

        $fileName = 'id_cards_bulk_' . now()->format('Y-m-d') . '.pdf';

        return $pdf->stream($fileName);
    }
}

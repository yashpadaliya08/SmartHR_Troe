<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Services\SalaryStructureService;
use App\Models\Employee;
use Illuminate\Http\Request;

class SalaryStructureController extends Controller
{
    public function __construct(protected SalaryStructureService $structureService)
    {}

    /**
     * Display a listing of the salary structures.
     */
    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('manage-payroll'), 403, 'Unauthorized to manage salary structures.');

        $structures = $this->structureService->paginate($request->get('per_page', 15));
        $components = $this->structureService->getAllComponents();
        
        // Fetch all active employees with their current active salary structure
        $employees = Employee::active()
            ->with(['currentSalary.salaryStructure', 'department', 'designation'])
            ->get();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'structures' => $structures,
                    'components' => $components,
                    'employees' => $employees,
                ]
            ]);
        }

        return view('salary.index', compact('structures', 'components', 'employees'));
    }

    /**
     * Store a newly created salary structure.
     */
    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('manage-payroll'), 403, 'Unauthorized to create salary structures.');

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:salary_structures,code',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'components' => 'required|array|min:1',
            'components.*.id' => 'required|exists:salary_components,id',
            'components.*.calculation_type' => 'required|in:flat,percentage',
            'components.*.amount' => 'nullable|numeric|min:0',
            'components.*.percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        try {
            $structure = $this->structureService->create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Salary Structure created successfully.',
                'data' => $structure,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Display the specified salary structure.
     */
    public function show(string $uuid)
    {
        abort_unless(auth()->user()->can('manage-payroll'), 403, 'Unauthorized to view salary structures.');

        try {
            $structure = SalaryStructure::where('uuid', $uuid)
                ->with(['components' => function ($query) {
                    $query->orderBy('sort_order', 'asc');
                }])
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => $structure,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Salary structure not found.',
            ], 404);
        }
    }

    /**
     * Update the specified salary structure.
     */
    public function update(Request $request, string $uuid)
    {
        abort_unless(auth()->user()->can('manage-payroll'), 403, 'Unauthorized to update salary structures.');

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'components' => 'required|array|min:1',
            'components.*.id' => 'required|exists:salary_components,id',
            'components.*.calculation_type' => 'required|in:flat,percentage',
            'components.*.amount' => 'nullable|numeric|min:0',
            'components.*.percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        try {
            $structure = $this->structureService->update($uuid, $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Salary Structure updated successfully.',
                'data' => $structure,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Remove the specified salary structure.
     */
    public function destroy(string $uuid)
    {
        abort_unless(auth()->user()->can('manage-payroll'), 403, 'Unauthorized to delete salary structures.');

        try {
            $this->structureService->delete($uuid);

            return response()->json([
                'success' => true,
                'message' => 'Salary Structure deleted successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Preview calculated values for a specific salary component setup and base salary.
     */
    public function preview(Request $request)
    {
        abort_unless(auth()->user()->can('manage-payroll'), 403, 'Unauthorized to preview salary calculations.');

        $request->validate([
            'base_salary' => 'required|numeric|min:0',
            'components' => 'required|array|min:1',
            'components.*.id' => 'required|exists:salary_components,id',
            'components.*.calculation_type' => 'required|in:flat,percentage',
            'components.*.amount' => 'nullable|numeric|min:0',
            'components.*.percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        try {
            $preview = $this->structureService->calculatePreview($request->components, $request->base_salary);

            return response()->json([
                'success' => true,
                'data' => $preview,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Assign a salary structure to an employee.
     */
    public function assign(Request $request)
    {
        abort_unless(auth()->user()->can('manage-payroll'), 403, 'Unauthorized to assign salary structures.');

        $request->validate([
            'employee_uuid' => 'required|exists:employees,uuid',
            'salary_structure_uuid' => 'required|exists:salary_structures,uuid',
            'base_salary' => 'required|numeric|min:0',
            'effective_from' => 'required|date',
            'revision_reason' => 'nullable|string|max:255',
        ]);

        try {
            $employeeSalary = $this->structureService->assignToEmployee(
                $request->employee_uuid,
                $request->salary_structure_uuid,
                $request->base_salary,
                $request->effective_from,
                $request->revision_reason
            );

            return response()->json([
                'success' => true,
                'message' => 'Salary Structure assigned to employee successfully.',
                'data' => $employeeSalary,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}

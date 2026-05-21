<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use App\Services\EmployeeService;
use App\Services\DepartmentService;
use App\Services\DesignationService;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function __construct(
        protected EmployeeService $employeeService,
        protected DepartmentService $departmentService,
        protected DesignationService $designationService
    ) {}

    public function index(Request $request)
    {
        $employees = $this->employeeService->paginate(
            perPage: $request->get('per_page', 15),
            search: $request->get('search'),
            filters: $request->only(['department_id', 'designation_id', 'employment_status', 'employment_type'])
        );

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $employees,
            ]);
        }

        $departments = $this->departmentService->getAllActive();
        return view('employees.index', compact('employees', 'departments'));
    }

    public function create()
    {
        $departments = $this->departmentService->getAllActive();
        $designations = $this->designationService->getAllActive();
        $managers = $this->employeeService->getActive();

        return view('employees.create', compact('departments', 'designations', 'managers'));
    }

    public function store(StoreEmployeeRequest $request)
    {
        try {
            $employee = $this->employeeService->create($request->validated());

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Employee {$employee->employee_code} created successfully",
                    'data' => $employee,
                ]);
            }

            return redirect()->route('employees.show', $employee->uuid)
                ->with('success', "Employee {$employee->employee_code} created successfully");
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(string $uuid)
    {
        $employee = $this->employeeService->findByUuid($uuid);

        if (!$employee) {
            abort(404, 'Employee not found');
        }

        return view('employees.show', compact('employee'));
    }

    public function edit(string $uuid)
    {
        $employee = $this->employeeService->findByUuid($uuid);

        if (!$employee) {
            abort(404, 'Employee not found');
        }

        $departments = $this->departmentService->getAllActive();
        $designations = $this->designationService->getAllActive();
        $managers = $this->employeeService->getActive();

        return view('employees.edit', compact('employee', 'departments', 'designations', 'managers'));
    }

    public function update(UpdateEmployeeRequest $request, string $uuid)
    {
        try {
            $employee = $this->employeeService->update($uuid, $request->validated());

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Employee updated successfully',
                    'data' => $employee,
                ]);
            }

            return redirect()->route('employees.show', $employee->uuid)
                ->with('success', 'Employee updated successfully');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(Request $request, string $uuid)
    {
        try {
            $this->employeeService->delete($uuid);

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Employee deleted successfully']);
            }

            return redirect()->route('employees.index')
                ->with('success', 'Employee deleted successfully');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Get designations for a department (AJAX).
     */
    public function getDesignations(int $departmentId)
    {
        $designations = $this->designationService->getByDepartment($departmentId);
        return response()->json(['success' => true, 'data' => $designations]);
    }
}

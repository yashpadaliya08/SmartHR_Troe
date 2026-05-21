<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Services\DepartmentService;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function __construct(protected DepartmentService $departmentService) {}

    public function index(Request $request)
    {
        $departments = $this->departmentService->paginate(
            perPage: $request->get('per_page', 15),
            search: $request->get('search')
        );

        if ($request->ajax()) {
            return response()->json(['success' => true, 'data' => $departments]);
        }

        return view('departments.index', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:departments,code',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:departments,id',
            'is_active' => 'boolean',
        ]);

        $department = $this->departmentService->create($request->all());

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Department created', 'data' => $department]);
        }
        return redirect()->route('departments.index')->with('success', 'Department created');
    }

    public function update(Request $request, string $uuid)
    {
        $department = $this->departmentService->findByUuid($uuid);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:departments,code,' . $department->id,
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:departments,id',
            'is_active' => 'boolean',
        ]);

        $department = $this->departmentService->update($uuid, $request->all());

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Department updated', 'data' => $department]);
        }
        return redirect()->route('departments.index')->with('success', 'Department updated');
    }

    public function destroy(Request $request, string $uuid)
    {
        $this->departmentService->delete($uuid);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Department deleted']);
        }
        return redirect()->route('departments.index')->with('success', 'Department deleted');
    }
}

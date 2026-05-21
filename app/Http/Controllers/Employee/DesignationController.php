<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Services\DesignationService;
use Illuminate\Http\Request;

class DesignationController extends Controller
{
    public function __construct(protected DesignationService $designationService) {}

    public function index(Request $request)
    {
        $designations = $this->designationService->paginate(
            perPage: $request->get('per_page', 15),
            search: $request->get('search')
        );

        if ($request->ajax()) {
            return response()->json(['success' => true, 'data' => $designations]);
        }

        return view('designations.index', compact('designations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:designations,code',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'level' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $designation = $this->designationService->create($request->all());

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Designation created', 'data' => $designation]);
        }
        return redirect()->route('designations.index')->with('success', 'Designation created');
    }

    public function update(Request $request, string $uuid)
    {
        $designation = $this->designationService->findByUuid($uuid);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:designations,code,' . $designation->id,
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'level' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $designation = $this->designationService->update($uuid, $request->all());

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Designation updated', 'data' => $designation]);
        }
        return redirect()->route('designations.index')->with('success', 'Designation updated');
    }

    public function destroy(Request $request, string $uuid)
    {
        $this->designationService->delete($uuid);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Designation deleted']);
        }
        return redirect()->route('designations.index')->with('success', 'Designation deleted');
    }
}

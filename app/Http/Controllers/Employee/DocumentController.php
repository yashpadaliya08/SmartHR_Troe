<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Services\DocumentService;
use App\Services\EmployeeService;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function __construct(
        protected DocumentService $documentService,
        protected EmployeeService $employeeService
    ) {}

    /**
     * Display the document vault for an employee.
     */
    public function index(string $uuid)
    {
        $employee   = $this->employeeService->findByUuid($uuid);

        if (!$employee) {
            abort(404, 'Employee not found');
        }

        $documents  = $this->documentService->getForEmployee($employee);
        $categories = $this->documentService->getCategories();

        return view('employees.documents.index', compact('employee', 'documents', 'categories'));
    }

    /**
     * Upload a new document to an employee's vault.
     */
    public function store(Request $request, string $uuid)
    {
        $employee = $this->employeeService->findByUuid($uuid);

        if (!$employee) {
            abort(404, 'Employee not found');
        }

        $request->validate([
            'document_category_id' => 'required|exists:document_categories,id',
            'title'                => 'required|string|max:255',
            'file'                 => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
            'expiry_date'          => 'nullable|date|after:today',
            'notes'                => 'nullable|string|max:1000',
        ]);

        try {
            $document = $this->documentService->upload(
                $employee,
                $request->only(['document_category_id', 'title', 'expiry_date', 'notes']),
                $request->file('file')
            );

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Document uploaded successfully',
                    'data'    => $document->load('category'),
                ]);
            }

            return redirect()
                ->route('employees.documents.index', $uuid)
                ->with('success', 'Document uploaded successfully');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return back()->with('error', 'Upload failed: ' . $e->getMessage());
        }
    }

    /**
     * Download / stream a document securely.
     */
    public function download(string $docUuid)
    {
        $document = $this->documentService->findByUuid($docUuid);

        $storagePath = storage_path('app/public/' . $document->file_path);

        if (!file_exists($storagePath)) {
            abort(404, 'File not found on server');
        }

        return response()->download($storagePath, $document->file_name);
    }

    /**
     * Update document metadata (title, category, expiry, notes).
     */
    public function update(Request $request, string $docUuid)
    {
        $document = $this->documentService->findByUuid($docUuid);

        $request->validate([
            'title'                => 'required|string|max:255',
            'document_category_id' => 'required|exists:document_categories,id',
            'expiry_date'          => 'nullable|date',
            'notes'                => 'nullable|string|max:1000',
        ]);

        try {
            $document = $this->documentService->update($document, $request->all());

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Document updated successfully',
                    'data'    => $document,
                ]);
            }

            return back()->with('success', 'Document updated successfully');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Mark a document as verified (HR/Admin only).
     */
    public function verify(Request $request, string $docUuid)
    {
        $document = $this->documentService->findByUuid($docUuid);

        try {
            $document = $this->documentService->verify($document, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Document verified successfully',
                'verified_at' => $document->verified_at->format('d M Y, H:i'),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * Delete a document from the vault.
     */
    public function destroy(Request $request, string $docUuid)
    {
        $document = $this->documentService->findByUuid($docUuid);

        try {
            $employeeUuid = $document->documentable->uuid ?? null;
            $this->documentService->delete($document);

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Document deleted successfully']);
            }

            return redirect()
                ->route('employees.documents.index', $employeeUuid)
                ->with('success', 'Document deleted successfully');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return back()->with('error', $e->getMessage());
        }
    }
}

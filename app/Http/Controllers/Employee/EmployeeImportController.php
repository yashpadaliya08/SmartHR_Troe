<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Services\EmployeeImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class EmployeeImportController extends Controller
{
    public function __construct(protected EmployeeImportService $importService)
    {}

    /**
     * Display the import page.
     */
    public function index()
    {
        abort_unless(auth()->user()->can('manage-employees'), 403, 'Unauthorized to import employees.');
        return view('employees.import');
    }

    /**
     * Generate and download a sample CSV template.
     */
    public function downloadTemplate()
    {
        abort_unless(auth()->user()->can('manage-employees'), 403, 'Unauthorized to download template.');

        $headers = [
            'first_name',
            'last_name',
            'email',
            'employee_code',
            'personal_email',
            'phone',
            'date_of_birth',
            'gender',
            'department',
            'designation',
            'joining_date',
            'employment_type',
            'employment_status'
        ];

        $sampleRow = [
            'John',
            'Doe',
            'john.doe@example.com',
            'EMP-10045',
            'john.personal@gmail.com',
            '+919876543210',
            '1992-08-15',
            'male',
            'Engineering',
            'Developer',
            '2026-05-01',
            'full_time',
            'active'
        ];

        $callback = function () use ($headers, $sampleRow) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);
            fputcsv($file, $sampleRow);
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="smarthr_employee_import_template.csv"',
        ]);
    }

    /**
     * Handle Step 1: Upload file and extract headers.
     */
    public function upload(Request $request)
    {
        abort_unless(auth()->user()->can('manage-employees'), 403, 'Unauthorized to upload import files.');

        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        try {
            $file = $request->file('file');
            
            // Generate a secure name and store in temp_imports
            $fileName = 'import_' . time() . '_' . Str_random(5) . '.csv';
            
            // Put it in local storage inside workspace temp_imports
            $tempDir = storage_path('app/temp_imports');
            if (!File::exists($tempDir)) {
                File::makeDirectory($tempDir, 0755, true);
            }

            $path = $file->move($tempDir, $fileName);
            $filePath = $path->getRealPath();

            $headers = $this->importService->extractHeaders($filePath);

            return response()->json([
                'success' => true,
                'headers' => $headers,
                'temp_file' => $filePath,
                'message' => 'File uploaded and parsed successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Upload parsing failed: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Handle Step 2: Validate the uploaded CSV against provided column mappings.
     */
    public function map(Request $request)
    {
        abort_unless(auth()->user()->can('manage-employees'), 403, 'Unauthorized to map columns.');

        $request->validate([
            'temp_file' => 'required|string',
            'mappings' => 'required|array',
        ]);

        try {
            $filePath = $request->temp_file;
            $mappings = $request->mappings;

            $validationResult = $this->importService->validateImport($filePath, $mappings);

            // Put validation results in session for fast final insert coordination
            session()->put('import_payload', [
                'temp_file' => $filePath,
                'mappings' => $mappings,
                'rows' => $validationResult['rows']
            ]);

            return response()->json([
                'success' => true,
                'rows' => array_slice($validationResult['rows'], 0, 5), // Preview first 5 rows
                'readyCount' => $validationResult['readyCount'],
                'errorCount' => $validationResult['errorCount'],
                'message' => 'Mappings compiled and validated.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Handle Step 3: Run final import of valid rows.
     */
    public function process(Request $request)
    {
        abort_unless(auth()->user()->can('manage-employees'), 403, 'Unauthorized to run bulk import.');

        $request->validate([
            'temp_file' => 'required|string',
        ]);

        try {
            $payload = session()->get('import_payload');
            
            if (!$payload || $payload['temp_file'] !== $request->temp_file) {
                throw new \Exception("Import session expired or mismatched. Please map columns again.");
            }

            // Filter only valid rows
            $validRows = array_filter($payload['rows'], fn($r) => $r['is_valid'] === true);

            if (empty($validRows)) {
                throw new \Exception("There are no valid employee records in the CSV payload to import.");
            }

            $importedCount = $this->importService->import($validRows);

            // Cleanup temp file from disk
            if (File::exists($request->temp_file)) {
                File::delete($request->temp_file);
            }

            // Flush session
            session()->forget('import_payload');

            return response()->json([
                'success' => true,
                'imported_count' => $importedCount,
                'message' => "Successfully imported {$importedCount} employees."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Bulk import failed: ' . $e->getMessage()
            ], 422);
        }
    }
}

// Inline helper for random string since we don't have it imported
if (!function_exists('Str_random')) {
    function Str_random($length = 16) {
        return \Illuminate\Support\Str::random($length);
    }
}

<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\User;
use App\Models\Department;
use App\Models\Designation;
use App\Models\EmployeeTimeline;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use App\Models\FiscalYear;
use App\Repositories\EmployeeRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EmployeeImportService
{
    public function __construct(
        protected EmployeeRepository $employeeRepo,
        protected QrCodeService $qrCodeService
    ) {}

    /**
     * Read headers from a CSV file.
     */
    public function extractHeaders(string $filePath): array
    {
        if (!file_exists($filePath) || !is_readable($filePath)) {
            throw new \Exception("File is not readable or does not exist.");
        }

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            throw new \Exception("Failed to open file.");
        }

        // Fetch first line
        $headers = fgetcsv($handle);
        fclose($handle);

        if (!$headers) {
            return [];
        }

        // Clean headers from BOM and spaces
        return array_map(function ($h) {
            return trim(preg_replace('/[\x{FEFF}\x{200B}-\x{200D}]/u', '', $h));
        }, $headers);
    }

    /**
     * Parse and validate CSV data using column mappings.
     */
    public function validateImport(string $filePath, array $mappings): array
    {
        if (!file_exists($filePath) || !is_readable($filePath)) {
            throw new \Exception("File not found.");
        }

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            throw new \Exception("Failed to open file.");
        }

        // Get headers first
        $headers = fgetcsv($handle);
        if (!$headers) {
            fclose($handle);
            return ['rows' => [], 'errors' => [], 'readyCount' => 0, 'errorCount' => 0];
        }

        // Standardize headers
        $cleanHeaders = array_map(function ($h) {
            return trim(preg_replace('/[\x{FEFF}\x{200B}-\x{200D}]/u', '', $h));
        }, $headers);

        $rows = [];
        $errors = [];
        $readyCount = 0;
        $errorCount = 0;
        $rowNumber = 1;

        // Cache departments and designations for speedy lookups
        $departments = Department::active()->get()->keyBy(fn($d) => strtolower($d->name));
        $designations = Designation::active()->get()->keyBy(fn($d) => strtolower($d->name));

        while (($data = fgetcsv($handle)) !== false) {
            $rowNumber++;
            
            // Map raw row values to System Field keys based on selected mapping index
            $mappedData = [];
            foreach ($mappings as $systemField => $csvHeaderIndex) {
                if ($csvHeaderIndex !== '' && isset($data[$csvHeaderIndex])) {
                    $mappedData[$systemField] = trim($data[$csvHeaderIndex]);
                } else {
                    $mappedData[$systemField] = null;
                }
            }

            // Run validations on this mapped row
            $rowErrors = [];

            // 1. First Name & Last Name
            if (empty($mappedData['first_name'])) {
                $rowErrors[] = "First Name is required.";
            }
            if (empty($mappedData['last_name'])) {
                $rowErrors[] = "Last Name is required.";
            }

            // 2. Email Address
            $email = $mappedData['email'] ?? null;
            if (empty($email)) {
                $rowErrors[] = "Email Address is required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $rowErrors[] = "Invalid Email format.";
            } else {
                // Check uniqueness in users and employees table
                $userExists = User::where('email', $email)->exists();
                $employeeExists = Employee::where('email', $email)->exists();
                if ($userExists || $employeeExists) {
                    $rowErrors[] = "Email '{$email}' is already registered in the system.";
                }
            }

            // 3. Employee Code
            $empCode = $mappedData['employee_code'] ?? null;
            if ($empCode) {
                if (Employee::where('employee_code', $empCode)->exists()) {
                    $rowErrors[] = "Employee Code '{$empCode}' is already taken.";
                }
            }

            // 4. Department Mapping
            $deptVal = $mappedData['department'] ?? null;
            $deptId = null;
            if (empty($deptVal)) {
                $rowErrors[] = "Department is required.";
            } else {
                $deptMatch = $departments->get(strtolower($deptVal)) 
                    ?? $departments->first(fn($d) => strtolower($d->code) === strtolower($deptVal));
                
                if ($deptMatch) {
                    $deptId = $deptMatch->id;
                    $mappedData['department_name'] = $deptMatch->name;
                } else {
                    $rowErrors[] = "Department '{$deptVal}' not found in active departments.";
                }
            }

            // 5. Designation Mapping
            $desigVal = $mappedData['designation'] ?? null;
            $desigId = null;
            if (empty($desigVal)) {
                $rowErrors[] = "Designation is required.";
            } else {
                $desigMatch = $designations->get(strtolower($desigVal))
                    ?? $designations->first(fn($d) => strtolower($d->code) === strtolower($desigVal));

                if ($desigMatch) {
                    $desigId = $desigMatch->id;
                    $mappedData['designation_name'] = $desigMatch->name;
                } else {
                    $rowErrors[] = "Designation '{$desigVal}' not found in active designations.";
                }
            }

            // 6. Joining Date
            $joiningDateVal = $mappedData['joining_date'] ?? null;
            $joiningDate = null;
            if (empty($joiningDateVal)) {
                $rowErrors[] = "Joining Date is required.";
            } else {
                try {
                    $joiningDate = Carbon::parse($joiningDateVal)->toDateString();
                    $mappedData['joining_date'] = $joiningDate;
                } catch (\Exception $e) {
                    $rowErrors[] = "Invalid Joining Date format ('{$joiningDateVal}').";
                }
            }

            // 7. Employment Type
            $typeVal = strtolower($mappedData['employment_type'] ?? 'full_time');
            // Clean type value
            $typeVal = str_replace(' ', '_', $typeVal);
            if (!in_array($typeVal, ['full_time', 'part_time', 'contract', 'intern'])) {
                $typeVal = 'full_time'; // fallback default
            }
            $mappedData['employment_type'] = $typeVal;

            // 8. Employment Status
            $statusVal = strtolower($mappedData['employment_status'] ?? 'active');
            if (!in_array($statusVal, ['active', 'probation', 'on_leave', 'terminated', 'resigned', 'retired'])) {
                $statusVal = 'active'; // fallback default
            }
            $mappedData['employment_status'] = $statusVal;

            // Save row record
            $mappedData['row_index'] = $rowNumber;
            $mappedData['department_id'] = $deptId;
            $mappedData['designation_id'] = $desigId;

            if (empty($rowErrors)) {
                $mappedData['is_valid'] = true;
                $readyCount++;
            } else {
                $mappedData['is_valid'] = false;
                $mappedData['validation_errors'] = $rowErrors;
                $errorCount++;
            }

            $rows[] = $mappedData;
        }

        fclose($handle);

        return [
            'rows' => $rows,
            'readyCount' => $readyCount,
            'errorCount' => $errorCount
        ];
    }

    /**
     * Process bulk insert inside database transaction.
     */
    public function import(array $validRows): int
    {
        return DB::transaction(function () use ($validRows) {
            $importedCount = 0;
            $activeFiscalYear = FiscalYear::where('is_current', true)->first();
            $leaveTypes = LeaveType::active()->get();

            foreach ($validRows as $row) {
                // 1. Create linked User account
                $user = User::create([
                    'uuid' => Str::uuid()->toString(),
                    'name' => trim($row['first_name'] . ' ' . $row['last_name']),
                    'email' => $row['email'],
                    'password' => Hash::make('welcome123'), // Default secure password
                    'is_active' => true,
                ]);

                // Assign role
                $user->assignRole('employee');

                // 2. Determine Employee Code
                $code = $row['employee_code'] ?? null;
                if (empty($code)) {
                    $code = $this->employeeRepo->getNextEmployeeCode();
                }

                // 3. QR Code Data
                $qrData = 'SMARTHR-' . $code . '-' . Str::random(8);

                // 4. Create Employee record
                $employee = Employee::create([
                    'uuid' => Str::uuid()->toString(),
                    'user_id' => $user->id,
                    'employee_code' => $code,
                    'first_name' => $row['first_name'],
                    'last_name' => $row['last_name'],
                    'email' => $row['email'],
                    'personal_email' => $row['personal_email'] ?? null,
                    'phone' => $row['phone'] ?? null,
                    'date_of_birth' => !empty($row['date_of_birth']) ? Carbon::parse($row['date_of_birth'])->toDateString() : null,
                    'gender' => $row['gender'] ?? 'male',
                    'department_id' => $row['department_id'],
                    'designation_id' => $row['designation_id'],
                    'joining_date' => $row['joining_date'],
                    'employment_type' => $row['employment_type'] ?? 'full_time',
                    'employment_status' => $row['employment_status'] ?? 'active',
                    'qr_code_data' => $qrData,
                ]);

                // 5. Generate QR Code image file
                try {
                    $qrPath = $this->qrCodeService->generateForEmployee($employee);
                    $employee->update(['qr_code_path' => $qrPath]);
                } catch (\Exception $e) {
                    // Fail silently or log if QR generation fails, so import isn't blocked
                }

                // 6. Create initial Timeline Entry
                EmployeeTimeline::create([
                    'employee_id' => $employee->id,
                    'event_type' => 'status_change',
                    'title' => 'Bulk Imported Onboarded',
                    'description' => "Bulk imported as {$row['designation_name']} in {$row['department_name']}",
                    'to_value' => 'active',
                    'effective_date' => $row['joining_date'],
                    'performed_by' => auth()->id(),
                ]);

                // 7. Seed initial Leave Balances for the current fiscal year
                if ($activeFiscalYear) {
                    foreach ($leaveTypes as $type) {
                        LeaveBalance::create([
                            'uuid' => Str::uuid()->toString(),
                            'employee_id' => $employee->id,
                            'leave_type_id' => $type->id,
                            'fiscal_year' => $activeFiscalYear->name,
                            'entitled' => $type->days_per_year,
                            'taken' => 0,
                            'carry_forward' => 0,
                            'adjustment' => 0,
                            'balance' => $type->days_per_year,
                        ]);
                    }
                }

                $importedCount++;
            }

            return $importedCount;
        });
    }
}

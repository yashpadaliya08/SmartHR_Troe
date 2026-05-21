<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Shift;
use App\Models\SalaryComponent;
use App\Models\SalaryStructure;
use App\Models\FiscalYear;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\Attendance;
use App\Models\AttendanceLog;
use App\Models\Payroll;
use App\Models\PayrollItem;
use App\Models\PayrollItemComponent;
use App\Models\EmployeeSalary;
use App\Models\EmployeeShift;
use App\Models\EmployeeEmergencyContact;
use App\Models\EmployeeExperience;
use App\Models\EmployeeEducation;
use App\Models\EmployeeBankDetail;
use App\Models\EmployeeTimeline;
use App\Models\TaxSlab;
use App\Models\Holiday;
use App\Enums\Gender;
use App\Enums\EmploymentType;
use App\Enums\EmploymentStatus;
use App\Enums\AttendanceStatus;
use App\Enums\AttendanceSource;
use App\Enums\LeaveStatus;
use App\Enums\PayrollStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Cleanup & Re-run Safety
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Alter account_number column to accommodate encrypted values (original migration is too short for model casts)
        DB::statement('ALTER TABLE employee_bank_details MODIFY account_number TEXT;');
        
        // Nullify head employee IDs first to avoid key constraints
        DB::table('departments')->update(['head_employee_id' => null]);
        
        // Truncate transaction-based tables
        PayrollItemComponent::truncate();
        PayrollItem::truncate();
        Payroll::truncate();
        AttendanceLog::truncate();
        Attendance::truncate();
        LeaveRequest::truncate();
        LeaveBalance::truncate();
        EmployeeEmergencyContact::truncate();
        EmployeeExperience::truncate();
        EmployeeEducation::truncate();
        EmployeeBankDetail::truncate();
        EmployeeTimeline::truncate();
        DB::table('employee_salary_components')->truncate();
        EmployeeSalary::truncate();
        DB::table('employee_shifts')->truncate();
        TaxSlab::truncate();
        Employee::truncate();
        
        // Delete all users except super admin and hr manager
        User::whereNotIn('email', ['admin@troesystem.com', 'hr@troesystem.com'])->delete();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Fetch Master / Lookup Records
        $deptAdmin = Department::where('code', 'ADM')->first();
        $deptEng = Department::where('code', 'ENG')->first();
        $deptHR = Department::where('code', 'HR')->first();
        $deptFin = Department::where('code', 'FIN')->first();
        $deptOps = Department::where('code', 'OPS')->first();

        $desigCEO = Designation::where('code', 'CEO')->first();
        $desigVP = Designation::where('code', 'VP-ENG')->first();
        $desigTL = Designation::where('code', 'TL')->first();
        $desigSrDev = Designation::where('code', 'SR-DEV')->first();
        $desigDev = Designation::where('code', 'DEV')->first();
        $desigJrDev = Designation::where('code', 'JR-DEV')->first();
        $desigIntern = Designation::where('code', 'INT')->first();
        $desigHR = Designation::where('code', 'HR-EXEC')->first();
        $desigAcct = Designation::where('code', 'ACCT')->first();
        $desigMgr = Designation::where('code', 'MGR')->first();

        $shiftGen = Shift::where('code', 'GEN')->first();
        $salaryStructure = SalaryStructure::where('code', 'STD')->first();
        $leaveTypes = LeaveType::where('is_active', true)->get();
        $salaryComponents = SalaryComponent::where('is_active', true)->get();
        $fiscalYear = FiscalYear::where('is_current', true)->first()?->name ?? '2026-2027';

        // 3. Map Salary Structure Components
        foreach ($salaryComponents as $comp) {
            DB::table('salary_structure_components')->updateOrInsert(
                ['salary_structure_id' => $salaryStructure->id, 'salary_component_id' => $comp->id],
                ['amount' => $comp->default_amount, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // 4. Seed Tax Slabs for 2026-2027
        $taxSlabs = [
            ['name' => 'Slab 1', 'min_income' => 0, 'max_income' => 300000, 'tax_rate' => 0],
            ['name' => 'Slab 2', 'min_income' => 300000, 'max_income' => 700000, 'tax_rate' => 5],
            ['name' => 'Slab 3', 'min_income' => 700000, 'max_income' => 1000000, 'tax_rate' => 10],
            ['name' => 'Slab 4', 'min_income' => 1000000, 'max_income' => 1200000, 'tax_rate' => 15],
            ['name' => 'Slab 5', 'min_income' => 1200000, 'max_income' => 1500000, 'tax_rate' => 20],
            ['name' => 'Slab 6', 'min_income' => 1500000, 'max_income' => 99999999, 'tax_rate' => 30],
        ];
        foreach ($taxSlabs as $slab) {
            TaxSlab::create(array_merge($slab, [
                'fiscal_year' => $fiscalYear,
                'is_active' => true,
            ]));
        }

        // 5. Link/Create Employee profiles for Admin and HR
        $adminUser = User::where('email', 'admin@troesystem.com')->first();
        $hrUser = User::where('email', 'hr@troesystem.com')->first();

        $employees = [];

        // Admin Employee
        $adminEmp = Employee::create([
            'user_id' => $adminUser->id,
            'employee_code' => 'EMP-001',
            'first_name' => 'Super',
            'last_name' => 'Admin',
            'email' => $adminUser->email,
            'personal_email' => 'admin.personal@troesystem.com',
            'phone' => '9876543210',
            'date_of_birth' => '1985-05-15',
            'gender' => Gender::MALE,
            'marital_status' => 'married',
            'blood_group' => 'A+',
            'nationality' => 'Indian',
            'national_id' => '123456789012',
            'department_id' => $deptAdmin->id,
            'designation_id' => $desigCEO->id,
            'joining_date' => '2024-04-01',
            'confirmation_date' => '2024-10-01',
            'employment_type' => EmploymentType::FULL_TIME,
            'employment_status' => EmploymentStatus::ACTIVE,
            'current_address' => '123, Troe Towers, MG Road, Bangalore - 560001',
            'permanent_address' => '123, Troe Towers, MG Road, Bangalore - 560001',
        ]);
        $employees[] = ['emp' => $adminEmp, 'gross' => 250000];

        // HR Manager Employee
        $hrEmp = Employee::create([
            'user_id' => $hrUser->id,
            'employee_code' => 'EMP-002',
            'first_name' => 'HR',
            'last_name' => 'Manager',
            'email' => $hrUser->email,
            'personal_email' => 'hr.personal@troesystem.com',
            'phone' => '9876543211',
            'date_of_birth' => '1990-08-20',
            'gender' => Gender::FEMALE,
            'marital_status' => 'single',
            'blood_group' => 'B+',
            'nationality' => 'Indian',
            'national_id' => '123456789013',
            'department_id' => $deptHR->id,
            'designation_id' => $desigMgr->id,
            'reporting_manager_id' => $adminEmp->id,
            'joining_date' => '2024-06-01',
            'confirmation_date' => '2024-12-01',
            'employment_type' => EmploymentType::FULL_TIME,
            'employment_status' => EmploymentStatus::ACTIVE,
            'current_address' => '456, Green Glen Layout, Bellandur, Bangalore - 560103',
            'permanent_address' => '456, Green Glen Layout, Bellandur, Bangalore - 560103',
        ]);
        $employees[] = ['emp' => $hrEmp, 'gross' => 110000];

        // 6. Define Mock Employee Specifications
        $specifications = [
            [
                'first_name' => 'Rohan',
                'last_name' => 'Verma',
                'email' => 'rohan.verma@troesystem.com',
                'personal_email' => 'rohan.v@gmail.com',
                'phone' => '9876543212',
                'date_of_birth' => '1991-03-12',
                'gender' => Gender::MALE,
                'marital_status' => 'married',
                'blood_group' => 'O+',
                'department_id' => $deptEng->id,
                'designation_id' => $desigTL->id,
                'reporting_manager_id' => $adminEmp->id, // reports to CEO
                'joining_date' => '2025-01-10',
                'employment_type' => EmploymentType::FULL_TIME,
                'role' => 'department_manager',
                'gross' => 95000,
            ],
            [
                'first_name' => 'Ananya',
                'last_name' => 'Iyer',
                'email' => 'ananya.iyer@troesystem.com',
                'personal_email' => 'ananya.iyer@gmail.com',
                'phone' => '9876543213',
                'date_of_birth' => '1993-07-25',
                'gender' => Gender::FEMALE,
                'marital_status' => 'single',
                'blood_group' => 'A-',
                'department_id' => $deptEng->id,
                'designation_id' => $desigSrDev->id,
                'reporting_manager_id' => null, // filled in loop to report to Rohan
                'joining_date' => '2025-04-15',
                'employment_type' => EmploymentType::FULL_TIME,
                'role' => 'employee',
                'gross' => 75000,
            ],
            [
                'first_name' => 'Vikram',
                'last_name' => 'Singh',
                'email' => 'vikram.singh@troesystem.com',
                'personal_email' => 'vikram.s@gmail.com',
                'phone' => '9876543214',
                'date_of_birth' => '1995-11-05',
                'gender' => Gender::MALE,
                'marital_status' => 'single',
                'blood_group' => 'B-',
                'department_id' => $deptEng->id,
                'designation_id' => $desigDev->id,
                'reporting_manager_id' => null, // reports to Rohan
                'joining_date' => '2025-08-01',
                'employment_type' => EmploymentType::FULL_TIME,
                'role' => 'employee',
                'gross' => 55000,
            ],
            [
                'first_name' => 'Karan',
                'last_name' => 'Mehta',
                'email' => 'karan.mehta@troesystem.com',
                'personal_email' => 'karan.mehta@outlook.com',
                'phone' => '9876543215',
                'date_of_birth' => '1998-02-18',
                'gender' => Gender::MALE,
                'marital_status' => 'single',
                'blood_group' => 'O-',
                'department_id' => $deptEng->id,
                'designation_id' => $desigJrDev->id,
                'reporting_manager_id' => null, // reports to Rohan
                'joining_date' => '2026-01-10',
                'employment_type' => EmploymentType::FULL_TIME,
                'role' => 'employee',
                'gross' => 35000,
            ],
            [
                'first_name' => 'Meera',
                'last_name' => 'Nair',
                'email' => 'meera.nair@troesystem.com',
                'personal_email' => 'meera.nair@gmail.com',
                'phone' => '9876543216',
                'date_of_birth' => '2001-05-30',
                'gender' => Gender::FEMALE,
                'marital_status' => 'single',
                'blood_group' => 'AB+',
                'department_id' => $deptEng->id,
                'designation_id' => $desigIntern->id,
                'reporting_manager_id' => null, // reports to Rohan
                'joining_date' => '2026-03-01',
                'employment_type' => EmploymentType::INTERN,
                'role' => 'employee',
                'gross' => 20000,
            ],
            [
                'first_name' => 'Aditi',
                'last_name' => 'Rao',
                'email' => 'aditi.rao@troesystem.com',
                'personal_email' => 'aditi.r@gmail.com',
                'phone' => '9876543217',
                'date_of_birth' => '1996-09-14',
                'gender' => Gender::FEMALE,
                'marital_status' => 'married',
                'blood_group' => 'A+',
                'department_id' => $deptHR->id,
                'designation_id' => $desigHR->id,
                'reporting_manager_id' => null, // reports to HR Manager
                'joining_date' => '2025-06-01',
                'employment_type' => EmploymentType::FULL_TIME,
                'role' => 'employee',
                'gross' => 45000,
            ],
            [
                'first_name' => 'Rajesh',
                'last_name' => 'Patel',
                'email' => 'rajesh.patel@troesystem.com',
                'personal_email' => 'rajesh.finance@gmail.com',
                'phone' => '9876543218',
                'date_of_birth' => '1990-12-05',
                'gender' => Gender::MALE,
                'marital_status' => 'married',
                'blood_group' => 'B+',
                'department_id' => $deptFin->id,
                'designation_id' => $desigAcct->id,
                'reporting_manager_id' => $adminEmp->id, // reports to CEO
                'joining_date' => '2025-03-01',
                'employment_type' => EmploymentType::FULL_TIME,
                'role' => 'accountant',
                'gross' => 50000,
            ],
            [
                'first_name' => 'Rahul',
                'last_name' => 'Sen',
                'email' => 'rahul.sen@troesystem.com',
                'personal_email' => 'rahul.sen@outlook.com',
                'phone' => '9876543219',
                'date_of_birth' => '1988-04-22',
                'gender' => Gender::MALE,
                'marital_status' => 'married',
                'blood_group' => 'O+',
                'department_id' => $deptOps->id,
                'designation_id' => $desigMgr->id,
                'reporting_manager_id' => $adminEmp->id, // reports to CEO
                'joining_date' => '2024-11-15',
                'employment_type' => EmploymentType::FULL_TIME,
                'role' => 'employee',
                'gross' => 80000,
            ]
        ];

        // 7. Seed Employees in Loop
        $empCodeCounter = 3;
        foreach ($specifications as $spec) {
            $user = User::create([
                'name' => $spec['first_name'] . ' ' . $spec['last_name'],
                'email' => $spec['email'],
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]);
            $user->assignRole($spec['role']);

            // Determine manager
            $managerId = $spec['reporting_manager_id'];
            if ($spec['email'] !== 'rohan.verma@troesystem.com' && $spec['email'] !== 'rajesh.patel@troesystem.com' && $spec['email'] !== 'rahul.sen@troesystem.com') {
                if ($spec['department_id'] === $deptEng->id) {
                    // Reports to Rohan Verma (Team Lead)
                    $rohanEmp = Employee::where('email', 'rohan.verma@troesystem.com')->first();
                    $managerId = $rohanEmp ? $rohanEmp->id : $adminEmp->id;
                } elseif ($spec['department_id'] === $deptHR->id) {
                    // Reports to HR Manager
                    $managerId = $hrEmp->id;
                }
            }

            $empCode = 'EMP-' . str_pad($empCodeCounter++, 3, '0', STR_PAD_LEFT);

            $emp = Employee::create([
                'user_id' => $user->id,
                'employee_code' => $empCode,
                'first_name' => $spec['first_name'],
                'last_name' => $spec['last_name'],
                'email' => $spec['email'],
                'personal_email' => $spec['personal_email'],
                'phone' => $spec['phone'],
                'date_of_birth' => $spec['date_of_birth'],
                'gender' => $spec['gender'],
                'marital_status' => $spec['marital_status'],
                'blood_group' => $spec['blood_group'],
                'nationality' => 'Indian',
                'national_id' => '1234567890' . ($empCodeCounter + 10),
                'department_id' => $spec['department_id'],
                'designation_id' => $spec['designation_id'],
                'reporting_manager_id' => $managerId,
                'joining_date' => $spec['joining_date'],
                'confirmation_date' => Carbon::parse($spec['joining_date'])->addMonths(6)->toDateString(),
                'employment_type' => $spec['employment_type'],
                'employment_status' => EmploymentStatus::ACTIVE,
                'current_address' => 'Flat No ' . rand(101, 909) . ', Silicon Residence, Bengaluru',
                'permanent_address' => 'Flat No ' . rand(101, 909) . ', Silicon Residence, Bengaluru',
            ]);

            $employees[] = ['emp' => $emp, 'gross' => $spec['gross']];
        }

        // Set Department Heads
        $engLead = Employee::where('email', 'rohan.verma@troesystem.com')->first();
        $deptEng->update(['head_employee_id' => $engLead->id]);
        $deptHR->update(['head_employee_id' => $hrEmp->id]);
        $deptAdmin->update(['head_employee_id' => $adminEmp->id]);

        // 8. Seed Related Sub-tables (Bank details, emergency contacts, shifts, timeline, salaries)
        foreach ($employees as $empSpec) {
            $emp = $empSpec['emp'];
            $gross = $empSpec['gross'];

            // Bank Detail
            EmployeeBankDetail::create([
                'employee_id' => $emp->id,
                'bank_name' => ['HDFC Bank', 'ICICI Bank', 'State Bank of India', 'Axis Bank'][rand(0, 3)],
                'account_number' => '501000' . rand(100000, 999999),
                'ifsc_code' => 'IFSC000' . rand(1000, 9999),
                'branch_name' => 'Electronic City, Bengaluru',
                'account_type' => 'savings',
                'is_primary' => true,
            ]);

            // Emergency Contacts
            EmployeeEmergencyContact::create([
                'employee_id' => $emp->id,
                'name' => 'Sanjay ' . $emp->last_name,
                'relationship' => $emp->gender === Gender::MALE ? 'Father' : 'Spouse',
                'phone' => '988000' . rand(10000, 99999),
                'email' => 'sanjay' . strtolower($emp->last_name) . '@gmail.com',
                'address' => $emp->current_address,
                'is_primary' => true,
            ]);

            // Shift Assignment
            EmployeeShift::create([
                'employee_id' => $emp->id,
                'shift_id' => $shiftGen->id,
                'start_date' => $emp->joining_date,
                'is_active' => true,
            ]);

            // Onboard timeline event
            EmployeeTimeline::create([
                'employee_id' => $emp->id,
                'event_type' => 'status_change',
                'title' => 'Employee Onboarded',
                'description' => "Joined Troe System as {$emp->designation->name} in {$emp->department->name} department",
                'from_value' => 'None',
                'to_value' => 'Active',
                'effective_date' => $emp->joining_date,
                'performed_by' => $adminUser->id,
            ]);

            // Education & Experience
            EmployeeEducation::create([
                'employee_id' => $emp->id,
                'degree' => $emp->designation_id === $desigIntern->id ? 'B.Tech Pursuing' : 'B.Tech Computer Science',
                'institution' => 'Visvesvaraya Technological University',
                'field_of_study' => 'Information Technology',
                'start_date' => Carbon::parse($emp->joining_date)->subYears(4)->toDateString(),
                'end_date' => Carbon::parse($emp->joining_date)->subMonths(3)->toDateString(),
                'grade' => 'First Class with Distinction',
            ]);

            if ($emp->designation_id !== $desigIntern->id && $emp->designation_id !== $desigJrDev->id) {
                EmployeeExperience::create([
                    'employee_id' => $emp->id,
                    'company_name' => 'Wipro Technologies',
                    'designation' => 'Software Engineer',
                    'start_date' => Carbon::parse($emp->joining_date)->subYears(3)->toDateString(),
                    'end_date' => Carbon::parse($emp->joining_date)->subDays(10)->toDateString(),
                    'description' => 'Worked on microservices architecture and client dashboard portals.',
                ]);
            }

            // SALARY COMPENSATION
            // Create active EmployeeSalary record
            $empSalary = EmployeeSalary::create([
                'employee_id' => $emp->id,
                'salary_structure_id' => $salaryStructure->id,
                'base_salary' => $gross,
                'effective_from' => $emp->joining_date,
                'is_active' => true,
                'revision_reason' => 'Initial compensation placement',
            ]);

            // Math breakdowns for standard Indian taxes/allowances
            $basic = round($gross * 0.50, 2);
            $hra = round($basic * 0.40, 2);
            $da = round($basic * 0.10, 2);
            $ca = 1600.00;
            $ma = 1250.00;
            $sa = round($gross - ($basic + $hra + $da + $ca + $ma), 2);
            if ($sa < 0) $sa = 0; // Safeguard for small salaries

            $pf = round($basic * 0.12, 2);
            $esi = round($basic * 0.0075, 2);
            $pt = 200.00;

            $componentsMap = [
                'BASIC' => $basic,
                'HRA' => $hra,
                'DA' => $da,
                'CA' => $ca,
                'MA' => $ma,
                'SA' => $sa,
                'PF' => $pf,
                'ESI' => $esi,
                'PT' => $pt,
            ];

            foreach ($componentsMap as $code => $amt) {
                $compRecord = $salaryComponents->firstWhere('code', $code);
                if ($compRecord && $amt > 0) {
                    $empSalary->components()->attach($compRecord->id, ['amount' => $amt]);
                }
            }

            // 9. Leave Balances
            foreach ($leaveTypes as $lt) {
                // Check gender applicability
                if ($lt->applicable_gender !== 'all' && $lt->applicable_gender !== strtolower($emp->gender->value)) {
                    continue;
                }

                $entitled = $lt->days_per_year;
                $carryForward = ($lt->code === 'EL') ? rand(1, 4) : 0;
                $taken = ($entitled > 0) ? rand(0, 3) : 0;
                $balance = $entitled + $carryForward - $taken;

                LeaveBalance::create([
                    'employee_id' => $emp->id,
                    'leave_type_id' => $lt->id,
                    'fiscal_year' => $fiscalYear,
                    'entitled' => $entitled,
                    'taken' => $taken,
                    'carry_forward' => $carryForward,
                    'adjustment' => 0,
                    'balance' => $balance,
                ]);
            }
        }

        // 10. Seed Leave Requests
        $clLeave = LeaveType::where('code', 'CL')->first();
        $slLeave = LeaveType::where('code', 'SL')->first();
        $elLeave = LeaveType::where('code', 'EL')->first();

        // Historical Approved Leaves
        $approvedLeaves = [
            [
                'email' => 'ananya.iyer@troesystem.com',
                'leave' => $clLeave,
                'start' => '2026-04-10',
                'end' => '2026-04-11',
                'days' => 2,
                'reason' => 'Attending family cousin marriage function.',
            ],
            [
                'email' => 'vikram.singh@troesystem.com',
                'leave' => $slLeave,
                'start' => '2026-04-20',
                'end' => '2026-04-20',
                'days' => 1,
                'reason' => 'Severe headache and high body temperature.',
            ],
            [
                'email' => 'rohan.verma@troesystem.com',
                'leave' => $elLeave,
                'start' => '2026-04-06',
                'end' => '2026-04-08',
                'days' => 3,
                'reason' => 'Traveling to home town for ancestral pooja.',
            ]
        ];

        foreach ($approvedLeaves as $al) {
            $emp = Employee::where('email', $al['email'])->first();
            if ($emp) {
                LeaveRequest::create([
                    'employee_id' => $emp->id,
                    'leave_type_id' => $al['leave']->id,
                    'start_date' => $al['start'],
                    'end_date' => $al['end'],
                    'total_days' => $al['days'],
                    'is_half_day' => false,
                    'reason' => $al['reason'],
                    'status' => LeaveStatus::APPROVED,
                    'approved_by' => $hrUser->id,
                    'approved_at' => Carbon::parse($al['start'])->subDays(2)->toDateTimeString(),
                ]);
            }
        }

        // Future Pending Leaves
        $pendingLeaves = [
            [
                'email' => 'karan.mehta@troesystem.com',
                'leave' => $clLeave,
                'start' => '2026-05-25',
                'end' => '2026-05-26',
                'days' => 2,
                'reason' => 'Applying for personal passport biometric appointment.',
            ],
            [
                'email' => 'ananya.iyer@troesystem.com',
                'leave' => $elLeave,
                'start' => '2026-06-02',
                'end' => '2026-06-05',
                'days' => 4,
                'reason' => 'Summer vacation travel with parents to Kashmir.',
            ]
        ];

        foreach ($pendingLeaves as $pl) {
            $emp = Employee::where('email', $pl['email'])->first();
            if ($emp) {
                LeaveRequest::create([
                    'employee_id' => $emp->id,
                    'leave_type_id' => $pl['leave']->id,
                    'start_date' => $pl['start'],
                    'end_date' => $pl['end'],
                    'total_days' => $pl['days'],
                    'is_half_day' => false,
                    'reason' => $pl['reason'],
                    'status' => LeaveStatus::PENDING,
                ]);
            }
        }

        // Historical Rejected Leave
        $rejEmp = Employee::where('email', 'vikram.singh@troesystem.com')->first();
        if ($rejEmp) {
            LeaveRequest::create([
                'employee_id' => $rejEmp->id,
                'leave_type_id' => $clLeave->id,
                'start_date' => '2026-05-15',
                'end_date' => '2026-05-15',
                'total_days' => 1,
                'is_half_day' => false,
                'reason' => 'Watching sports cricket match.',
                'status' => LeaveStatus::REJECTED,
                'approved_by' => $hrUser->id,
                'approved_at' => '2026-05-14 11:00:00',
                'rejection_reason' => 'Rejected due to high delivery deliverables on critical project timeline.',
            ]);
        }

        // 11. Seed Attendance & Scan Logs (May 1st, 2026 to May 20th, 2026)
        $startDate = Carbon::create(2026, 5, 1);
        $endDate = Carbon::create(2026, 5, 20);
        $holidays = Holiday::pluck('date')->map(fn($d) => $d->toDateString())->toArray();

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $dateStr = $date->toDateString();

            if ($date->isWeekend()) {
                // Weekend records
                foreach ($employees as $empSpec) {
                    Attendance::create([
                        'employee_id' => $empSpec['emp']->id,
                        'date' => $dateStr,
                        'status' => AttendanceStatus::WEEKEND,
                        'total_hours' => 0,
                    ]);
                }
            } elseif (in_array($dateStr, $holidays)) {
                // Holiday records
                foreach ($employees as $empSpec) {
                    Attendance::create([
                        'employee_id' => $empSpec['emp']->id,
                        'date' => $dateStr,
                        'status' => AttendanceStatus::HOLIDAY,
                        'total_hours' => 0,
                    ]);
                }
            } else {
                // Business days
                foreach ($employees as $empSpec) {
                    $emp = $empSpec['emp'];

                    // Check if employee on approved leave
                    $hasLeave = LeaveRequest::where('employee_id', $emp->id)
                        ->where('status', LeaveStatus::APPROVED)
                        ->whereDate('start_date', '<=', $dateStr)
                        ->whereDate('end_date', '>=', $dateStr)
                        ->exists();

                    if ($hasLeave) {
                        Attendance::create([
                            'employee_id' => $emp->id,
                            'date' => $dateStr,
                            'status' => AttendanceStatus::ON_LEAVE,
                            'total_hours' => 0,
                        ]);
                        continue;
                    }

                    // Present / Absent / Late distribution
                    $roll = rand(1, 100);

                    if ($roll <= 4) {
                        // Absent
                        Attendance::create([
                            'employee_id' => $emp->id,
                            'date' => $dateStr,
                            'status' => AttendanceStatus::ABSENT,
                            'total_hours' => 0,
                        ]);
                    } elseif ($roll <= 8) {
                        // Half day
                        $checkIn = Carbon::createFromFormat('Y-m-d H:i:s', $dateStr . ' 09:00:00')->addMinutes(rand(-10, 10));
                        $checkOut = Carbon::createFromFormat('Y-m-d H:i:s', $dateStr . ' 13:30:00');
                        Attendance::create([
                            'employee_id' => $emp->id,
                            'date' => $dateStr,
                            'check_in' => $checkIn,
                            'check_out' => $checkOut,
                            'status' => AttendanceStatus::HALF_DAY,
                            'total_hours' => 4.5,
                            'source' => AttendanceSource::QR_SCAN,
                        ]);

                        // Seed scan log
                        AttendanceLog::create([
                            'employee_id' => $emp->id,
                            'scanned_at' => $checkIn,
                            'scan_type' => 'check_in',
                            'source' => 'qr_scan',
                            'device_info' => 'Mozilla/5.0 Chrome/120.0',
                            'ip_address' => '192.168.1.10' . rand(0,9),
                            'location' => 'Troe HQ, Bangalore',
                            'qr_data' => $emp->uuid . '|' . $dateStr,
                        ]);
                    } else {
                        // Present or Late
                        $isLate = ($roll >= 92); // 8% late rate
                        
                        if ($isLate) {
                            $checkIn = Carbon::createFromFormat('Y-m-d H:i:s', $dateStr . ' 09:16:00')->addMinutes(rand(1, 25));
                            $lateMinutes = $checkIn->diffInMinutes(Carbon::parse($dateStr . ' 09:00:00'));
                            $status = AttendanceStatus::LATE;
                        } else {
                            $checkIn = Carbon::createFromFormat('Y-m-d H:i:s', $dateStr . ' 08:45:00')->addMinutes(rand(0, 30));
                            $lateMinutes = 0;
                            $status = AttendanceStatus::PRESENT;
                        }

                        $checkOut = Carbon::createFromFormat('Y-m-d H:i:s', $dateStr . ' 18:00:00')->addMinutes(rand(0, 45));
                        $totalHours = round($checkOut->diffInMinutes($checkIn) / 60, 2);

                        // Overtime (anything above 9 hours including break is overtime)
                        $overtime = ($totalHours > 9.0) ? round($totalHours - 9.0, 2) : 0;

                        Attendance::create([
                            'employee_id' => $emp->id,
                            'date' => $dateStr,
                            'check_in' => $checkIn,
                            'check_out' => $checkOut,
                            'check_in_ip' => '192.168.1.1' . rand(0, 9),
                            'check_out_ip' => '192.168.1.1' . rand(0, 9),
                            'check_in_location' => 'Troe HQ, Bangalore',
                            'check_out_location' => 'Troe HQ, Bangalore',
                            'status' => $status,
                            'source' => AttendanceSource::QR_SCAN,
                            'total_hours' => $totalHours,
                            'overtime_hours' => $overtime,
                            'late_minutes' => $lateMinutes,
                        ]);

                        // Seed scan logs
                        AttendanceLog::create([
                            'employee_id' => $emp->id,
                            'scanned_at' => $checkIn,
                            'scan_type' => 'check_in',
                            'source' => 'qr_scan',
                            'device_info' => 'Mozilla/5.0 Chrome/120.0',
                            'ip_address' => '192.168.1.1' . rand(0,9),
                            'location' => 'Troe HQ, Bangalore',
                            'qr_data' => $emp->uuid . '|' . $dateStr,
                        ]);

                        AttendanceLog::create([
                            'employee_id' => $emp->id,
                            'scanned_at' => $checkOut,
                            'scan_type' => 'check_out',
                            'source' => 'qr_scan',
                            'device_info' => 'Mozilla/5.0 Chrome/120.0',
                            'ip_address' => '192.168.1.1' . rand(0,9),
                            'location' => 'Troe HQ, Bangalore',
                            'qr_data' => $emp->uuid . '|' . $dateStr,
                        ]);
                    }
                }
            }
        }

        // 12. Seed Payroll (April 2026 - Disbursed & Locked, and May 2026 - Draft)
        
        // Month: 4 (April), Year: 2026
        $this->generatePayrollForPeriod(4, 2026, PayrollStatus::DISBURSED, $employees, $salaryComponents, $adminUser->id);

        // Month: 5 (May), Year: 2026
        $this->generatePayrollForPeriod(5, 2026, PayrollStatus::COMPUTED, $employees, $salaryComponents, $adminUser->id);
    }

    /**
     * Compute and seed a payroll run period.
     */
    protected function generatePayrollForPeriod(int $month, int $year, PayrollStatus $status, array $employees, $salaryComponents, int $userId): void
    {
        $payroll = Payroll::create([
            'month' => $month,
            'year' => $year,
            'status' => $status,
            'total_employees' => count($employees),
            'total_gross' => 0,
            'total_deductions' => 0,
            'total_net' => 0,
            'processed_by' => $userId,
            'locked_by' => $status === PayrollStatus::DISBURSED ? $userId : null,
            'locked_at' => $status === PayrollStatus::DISBURSED ? now() : null,
        ]);

        $payrollGross = 0;
        $payrollDeductions = 0;
        $payrollNet = 0;

        // Working Days (approx 22 for standard business month)
        $workingDays = 22.00;

        foreach ($employees as $empSpec) {
            $emp = $empSpec['emp'];
            $baseGross = $empSpec['gross'];

            // Simulation of attendances
            $presentDays = $month === 4 ? 21.00 : 13.50; // April is fully completed, May is mid-month
            $leaveDays = $month === 4 ? 1.00 : 0.00;
            $overtime = $month === 4 ? rand(2, 8) : rand(0, 2);

            $grossSalary = 0;
            $totalDeductions = 0;
            $earnings = [];
            $deductions = [];

            // Fetch basic salary components
            $basic = round($baseGross * 0.50, 2);
            $hra = round($basic * 0.40, 2);
            $da = round($basic * 0.10, 2);
            $ca = 1600.00;
            $ma = 1250.00;
            $sa = round($baseGross - ($basic + $hra + $da + $ca + $ma), 2);
            if ($sa < 0) $sa = 0;

            $pf = round($basic * 0.12, 2);
            $esi = round($basic * 0.0075, 2);
            $pt = 200.00;

            $componentsMap = [
                'BASIC' => ['type' => 'earning', 'amt' => $basic],
                'HRA' => ['type' => 'earning', 'amt' => $hra],
                'DA' => ['type' => 'earning', 'amt' => $da],
                'CA' => ['type' => 'earning', 'amt' => $ca],
                'MA' => ['type' => 'earning', 'amt' => $ma],
                'SA' => ['type' => 'earning', 'amt' => $sa],
                'PF' => ['type' => 'deduction', 'amt' => $pf],
                'ESI' => ['type' => 'deduction', 'amt' => $esi],
                'PT' => ['type' => 'deduction', 'amt' => $pt],
            ];

            foreach ($componentsMap as $code => $spec) {
                $compRecord = $salaryComponents->firstWhere('code', $code);
                if (!$compRecord) continue;

                $amount = $spec['amt'];
                
                // Pro-rate by attendance
                if ($workingDays > 0) {
                    $amount = round(($amount / $workingDays) * ($presentDays + $leaveDays), 2);
                }

                if ($spec['type'] === 'earning') {
                    $grossSalary += $amount;
                    $earnings[] = ['id' => $compRecord->id, 'amt' => $amount];
                } else {
                    $totalDeductions += $amount;
                    $deductions[] = ['id' => $compRecord->id, 'amt' => $amount];
                }
            }

            // Simplified Income Tax (3% to 15% depending on gross)
            $taxAmount = 0;
            if ($grossSalary > 100000) {
                $taxAmount = round($grossSalary * 0.15, 2);
            } elseif ($grossSalary > 60000) {
                $taxAmount = round($grossSalary * 0.10, 2);
            } elseif ($grossSalary > 30000) {
                $taxAmount = round($grossSalary * 0.05, 2);
            }

            $totalDeductions += $taxAmount;
            $netSalary = round($grossSalary - $totalDeductions, 2);

            $payrollItem = PayrollItem::create([
                'payroll_id' => $payroll->id,
                'employee_id' => $emp->id,
                'working_days' => $workingDays,
                'present_days' => $presentDays,
                'leave_days' => $leaveDays,
                'overtime_hours' => $overtime,
                'base_salary' => $baseGross,
                'gross_salary' => $grossSalary,
                'total_deductions' => $totalDeductions,
                'net_salary' => $netSalary,
                'tax_amount' => $taxAmount,
                'status' => $status === PayrollStatus::DISBURSED ? 'paid' : 'computed',
            ]);

            // Seed Components breakdowns
            foreach ($earnings as $earning) {
                PayrollItemComponent::create([
                    'payroll_item_id' => $payrollItem->id,
                    'salary_component_id' => $earning['id'],
                    'type' => 'earning',
                    'amount' => $earning['amt'],
                ]);
            }

            foreach ($deductions as $deduction) {
                PayrollItemComponent::create([
                    'payroll_item_id' => $payrollItem->id,
                    'salary_component_id' => $deduction['id'],
                    'type' => 'deduction',
                    'amount' => $deduction['amt'],
                ]);
            }

            $payrollGross += $grossSalary;
            $payrollDeductions += $totalDeductions;
            $payrollNet += $netSalary;
        }

        $payroll->update([
            'total_gross' => $payrollGross,
            'total_deductions' => $payrollDeductions,
            'total_net' => $payrollNet,
        ]);
    }
}

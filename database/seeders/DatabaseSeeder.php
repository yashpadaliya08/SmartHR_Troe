<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Designation;
use App\Models\DocumentCategory;
use App\Models\LeaveType;
use App\Models\Shift;
use App\Models\SalaryComponent;
use App\Models\SalaryStructure;
use App\Models\FiscalYear;
use App\Models\Holiday;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        // Create Super Admin user
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@troesystem.com',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);
        $admin->assignRole('super_admin');

        // HR Manager
        $hr = User::create([
            'name' => 'HR Manager',
            'email' => 'hr@troesystem.com',
            'password' => Hash::make('hr123456'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);
        $hr->assignRole('hr_manager');

        // Fiscal Year
        FiscalYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-04-01',
            'end_date' => '2027-03-31',
            'is_current' => true,
            'is_active' => true,
        ]);

        // Departments
        $departments = [
            ['name' => 'Human Resources', 'code' => 'HR'],
            ['name' => 'Engineering', 'code' => 'ENG'],
            ['name' => 'Finance', 'code' => 'FIN'],
            ['name' => 'Marketing', 'code' => 'MKT'],
            ['name' => 'Sales', 'code' => 'SAL'],
            ['name' => 'Operations', 'code' => 'OPS'],
            ['name' => 'IT Support', 'code' => 'ITS'],
            ['name' => 'Administration', 'code' => 'ADM'],
        ];

        foreach ($departments as $dept) {
            Department::create(array_merge($dept, ['is_active' => true]));
        }

        // Designations
        $designations = [
            ['name' => 'CEO', 'code' => 'CEO', 'level' => 1],
            ['name' => 'CTO', 'code' => 'CTO', 'level' => 2],
            ['name' => 'VP Engineering', 'code' => 'VP-ENG', 'level' => 3],
            ['name' => 'Senior Manager', 'code' => 'SR-MGR', 'level' => 4],
            ['name' => 'Manager', 'code' => 'MGR', 'level' => 5],
            ['name' => 'Team Lead', 'code' => 'TL', 'level' => 6],
            ['name' => 'Senior Developer', 'code' => 'SR-DEV', 'level' => 7],
            ['name' => 'Developer', 'code' => 'DEV', 'level' => 8],
            ['name' => 'Junior Developer', 'code' => 'JR-DEV', 'level' => 9],
            ['name' => 'HR Executive', 'code' => 'HR-EXEC', 'level' => 7],
            ['name' => 'Accountant', 'code' => 'ACCT', 'level' => 7],
            ['name' => 'Intern', 'code' => 'INT', 'level' => 10],
        ];

        foreach ($designations as $desig) {
            Designation::create(array_merge($desig, ['is_active' => true]));
        }

        // Leave Types (India-specific)
        $leaveTypes = [
            ['name' => 'Earned Leave', 'code' => 'EL', 'days_per_year' => 15, 'is_carry_forward' => true, 'max_carry_forward' => 10, 'is_encashable' => true],
            ['name' => 'Casual Leave', 'code' => 'CL', 'days_per_year' => 12, 'is_carry_forward' => false],
            ['name' => 'Sick Leave', 'code' => 'SL', 'days_per_year' => 12, 'is_carry_forward' => false],
            ['name' => 'Maternity Leave', 'code' => 'ML', 'days_per_year' => 182, 'applicable_gender' => 'female', 'is_paid' => true],
            ['name' => 'Paternity Leave', 'code' => 'PL', 'days_per_year' => 15, 'applicable_gender' => 'male', 'is_paid' => true],
            ['name' => 'Compensatory Off', 'code' => 'CO', 'days_per_year' => 0, 'is_carry_forward' => false],
            ['name' => 'Loss of Pay', 'code' => 'LOP', 'days_per_year' => 0, 'is_paid' => false, 'requires_approval' => true],
        ];

        foreach ($leaveTypes as $lt) {
            LeaveType::create(array_merge([
                'is_paid' => true,
                'is_carry_forward' => false,
                'is_encashable' => false,
                'requires_approval' => true,
                'is_active' => true,
                'applicable_gender' => 'all',
                'min_service_days' => 0,
            ], $lt));
        }

        // Shifts
        $shifts = [
            ['name' => 'General Shift', 'code' => 'GEN', 'start_time' => '09:00', 'end_time' => '18:00', 'break_duration' => 60, 'grace_period' => 15],
            ['name' => 'Morning Shift', 'code' => 'MOR', 'start_time' => '06:00', 'end_time' => '14:00', 'break_duration' => 30, 'grace_period' => 10],
            ['name' => 'Evening Shift', 'code' => 'EVE', 'start_time' => '14:00', 'end_time' => '22:00', 'break_duration' => 30, 'grace_period' => 10],
            ['name' => 'Night Shift', 'code' => 'NGT', 'start_time' => '22:00', 'end_time' => '06:00', 'break_duration' => 30, 'is_night_shift' => true, 'night_differential' => 10, 'grace_period' => 15],
        ];

        foreach ($shifts as $shift) {
            Shift::create(array_merge(['is_active' => true, 'is_night_shift' => false, 'night_differential' => 0], $shift));
        }

        // Salary Components (India-specific)
        $components = [
            ['name' => 'Basic Salary', 'code' => 'BASIC', 'type' => 'earning', 'is_taxable' => true, 'sort_order' => 1],
            ['name' => 'House Rent Allowance', 'code' => 'HRA', 'type' => 'earning', 'is_taxable' => true, 'calculation_type' => 'percentage', 'percentage_of' => 'BASIC', 'default_amount' => 40, 'sort_order' => 2],
            ['name' => 'Dearness Allowance', 'code' => 'DA', 'type' => 'earning', 'is_taxable' => true, 'calculation_type' => 'percentage', 'percentage_of' => 'BASIC', 'default_amount' => 10, 'sort_order' => 3],
            ['name' => 'Conveyance Allowance', 'code' => 'CA', 'type' => 'earning', 'is_taxable' => false, 'default_amount' => 1600, 'sort_order' => 4],
            ['name' => 'Medical Allowance', 'code' => 'MA', 'type' => 'earning', 'is_taxable' => false, 'default_amount' => 1250, 'sort_order' => 5],
            ['name' => 'Special Allowance', 'code' => 'SA', 'type' => 'earning', 'is_taxable' => true, 'sort_order' => 6],
            ['name' => 'Provident Fund', 'code' => 'PF', 'type' => 'deduction', 'calculation_type' => 'percentage', 'percentage_of' => 'BASIC', 'default_amount' => 12, 'sort_order' => 7],
            ['name' => 'ESI', 'code' => 'ESI', 'type' => 'deduction', 'calculation_type' => 'percentage', 'percentage_of' => 'BASIC', 'default_amount' => 0.75, 'sort_order' => 8],
            ['name' => 'Professional Tax', 'code' => 'PT', 'type' => 'deduction', 'default_amount' => 200, 'sort_order' => 9],
        ];

        foreach ($components as $comp) {
            SalaryComponent::create(array_merge([
                'is_fixed' => true, 'is_taxable' => false, 'is_active' => true,
                'calculation_type' => 'flat', 'percentage_of' => null, 'default_amount' => 0,
            ], $comp));
        }

        // Default Salary Structure
        $structure = SalaryStructure::create([
            'name' => 'Standard Structure',
            'code' => 'STD',
            'description' => 'Standard salary structure for full-time employees',
            'is_active' => true,
        ]);

        // Indian Holidays 2026
        $holidays = [
            ['name' => 'Republic Day', 'date' => '2026-01-26', 'type' => 'public'],
            ['name' => 'Holi', 'date' => '2026-03-17', 'type' => 'public'],
            ['name' => 'Good Friday', 'date' => '2026-04-03', 'type' => 'public'],
            ['name' => 'Independence Day', 'date' => '2026-08-15', 'type' => 'public'],
            ['name' => 'Gandhi Jayanti', 'date' => '2026-10-02', 'type' => 'public'],
            ['name' => 'Diwali', 'date' => '2026-10-20', 'type' => 'public'],
            ['name' => 'Christmas', 'date' => '2026-12-25', 'type' => 'public'],
        ];

        foreach ($holidays as $holiday) {
            Holiday::create(array_merge(['is_recurring' => false], $holiday));
        }

        // Company Settings
        Setting::setValue('company', 'name', 'Troe System');
        Setting::setValue('company', 'app_name', 'SmartHR');
        Setting::setValue('company', 'currency', 'INR');
        Setting::setValue('company', 'currency_symbol', '₹');
        Setting::setValue('attendance', 'standard_hours', '8', 'integer');
        Setting::setValue('attendance', 'grace_period', '15', 'integer');
        Setting::setValue('payroll', 'pay_day', '1', 'integer');

        // Document Categories
        $docCategories = [
            ['name' => 'Aadhaar Card',        'code' => 'AADHAAR',        'is_required' => true],
            ['name' => 'PAN Card',            'code' => 'PAN',            'is_required' => true],
            ['name' => 'Passport',            'code' => 'PASSPORT',       'is_required' => false],
            ['name' => 'Degree Certificate',  'code' => 'DEGREE',         'is_required' => false],
            ['name' => 'Offer Letter',        'code' => 'OFFER_LETTER',   'is_required' => true],
            ['name' => 'Employment Contract', 'code' => 'CONTRACT',       'is_required' => true],
            ['name' => 'Experience Letter',   'code' => 'EXP_LETTER',     'is_required' => false],
            ['name' => 'Salary Slip',         'code' => 'SALARY_SLIP',    'is_required' => false],
            ['name' => 'Profile Photo',       'code' => 'PHOTO',          'is_required' => false],
            ['name' => 'Bank Proof',          'code' => 'BANK_PROOF',     'is_required' => false],
            ['name' => 'Other',               'code' => 'OTHER',          'is_required' => false],
        ];
        foreach ($docCategories as $cat) {
            DocumentCategory::firstOrCreate(['code' => $cat['code']], array_merge($cat, ['is_active' => true]));
        }

        // To populate the system with comprehensive fake employees, attendance logs, leaves, and payrolls for testing:
        $this->call(SampleDataSeeder::class);
    }
}


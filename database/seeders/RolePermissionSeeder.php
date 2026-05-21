<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            // System
            'manage-settings', 'view-audit-logs',

            // Employees
            'manage-employees', 'view-employees', 'create-employees',
            'edit-employees', 'delete-employees', 'view-employee-salary',

            // Departments & Designations
            'manage-departments', 'manage-designations',

            // Attendance
            'manage-attendance', 'view-attendance', 'mark-attendance',
            'override-attendance', 'view-attendance-reports',

            // Leave
            'manage-leave-types', 'apply-leave', 'approve-leave',
            'view-leave-reports', 'manage-holidays',

            // Payroll
            'manage-payroll', 'process-payroll', 'view-payroll',
            'lock-payroll', 'view-payslip',

            // Documents
            'manage-documents', 'upload-documents', 'view-documents',

            // Reports
            'view-reports', 'export-reports',

            // Shifts
            'manage-shifts', 'view-shifts',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $hrManager = Role::firstOrCreate(['name' => 'hr_manager']);
        $hrManager->givePermissionTo([
            'manage-employees', 'view-employees', 'create-employees', 'edit-employees', 'delete-employees',
            'view-employee-salary', 'manage-departments', 'manage-designations',
            'manage-attendance', 'view-attendance', 'override-attendance', 'view-attendance-reports',
            'manage-leave-types', 'apply-leave', 'approve-leave', 'view-leave-reports', 'manage-holidays',
            'manage-payroll', 'process-payroll', 'view-payroll', 'lock-payroll', 'view-payslip',
            'manage-documents', 'upload-documents', 'view-documents',
            'view-reports', 'export-reports',
            'manage-shifts', 'view-shifts',
        ]);

        $deptManager = Role::firstOrCreate(['name' => 'department_manager']);
        $deptManager->givePermissionTo([
            'view-employees', 'view-attendance', 'mark-attendance', 'view-attendance-reports',
            'apply-leave', 'approve-leave', 'view-leave-reports',
            'view-payslip', 'view-documents', 'view-reports', 'view-shifts',
        ]);

        $accountant = Role::firstOrCreate(['name' => 'accountant']);
        $accountant->givePermissionTo([
            'view-employees', 'view-employee-salary',
            'manage-payroll', 'process-payroll', 'view-payroll', 'lock-payroll', 'view-payslip',
            'view-reports', 'export-reports',
            'apply-leave', 'mark-attendance',
        ]);

        $employee = Role::firstOrCreate(['name' => 'employee']);
        $employee->givePermissionTo([
            'view-employees', 'mark-attendance', 'view-attendance',
            'apply-leave', 'view-payslip',
            'upload-documents', 'view-documents', 'view-shifts',
        ]);

        $recruiter = Role::firstOrCreate(['name' => 'recruiter']);
        $recruiter->givePermissionTo([
            'view-employees', 'apply-leave', 'mark-attendance', 'view-attendance',
        ]);
    }
}

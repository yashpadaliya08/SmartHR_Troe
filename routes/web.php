<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Employee\EmployeeController;
use App\Http\Controllers\Employee\EmployeeImportController;
use App\Http\Controllers\Employee\IdCardController;
use App\Http\Controllers\Employee\DepartmentController;
use App\Http\Controllers\Employee\DesignationController;
use App\Http\Controllers\Employee\DocumentController;
use App\Http\Controllers\Attendance\AttendanceController;
use App\Http\Controllers\Attendance\QrScannerController;
use App\Http\Controllers\Attendance\ShiftController;
use App\Http\Controllers\Leave\LeaveRequestController;
use App\Http\Controllers\Leave\HolidayController;
use App\Http\Controllers\Payroll\PayrollController;
use App\Http\Controllers\Payroll\SalaryStructureController;
use App\Http\Controllers\Reports\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    // Forgot / Reset Password Routes
    Route::get('/forgot-password', [PasswordController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |----------------------------------------------------------------------
    | Password Management
    |----------------------------------------------------------------------
    */
    Route::get('/password/change', [PasswordController::class, 'showChangeForm'])->name('password.change');
    Route::post('/password/change', [PasswordController::class, 'change'])->name('password.update');
    Route::post('/employees/{uuid}/reset-password', [PasswordController::class, 'adminReset'])->name('employees.reset-password');

    /*
    |----------------------------------------------------------------------
    | Department & Designation Management
    |----------------------------------------------------------------------
    */
    Route::prefix('departments')->name('departments.')->group(function () {
        Route::get('/', [DepartmentController::class, 'index'])->name('index');
        Route::post('/', [DepartmentController::class, 'store'])->name('store');
        Route::put('/{uuid}', [DepartmentController::class, 'update'])->name('update');
        Route::delete('/{uuid}', [DepartmentController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('designations')->name('designations.')->group(function () {
        Route::get('/', [DesignationController::class, 'index'])->name('index');
        Route::post('/', [DesignationController::class, 'store'])->name('store');
        Route::put('/{uuid}', [DesignationController::class, 'update'])->name('update');
        Route::delete('/{uuid}', [DesignationController::class, 'destroy'])->name('destroy');
    });

    /*
    |----------------------------------------------------------------------
    | Employee Management
    |----------------------------------------------------------------------
    */
    Route::prefix('employees')->name('employees.')->group(function () {
        Route::get('/', [EmployeeController::class, 'index'])->name('index');
        Route::get('/create', [EmployeeController::class, 'create'])->name('create');
        Route::post('/', [EmployeeController::class, 'store'])->name('store');
        
        // Bulk Employee CSV Import Routes
        Route::get('/import', [EmployeeImportController::class, 'index'])->name('import.index');
        Route::get('/import/template', [EmployeeImportController::class, 'downloadTemplate'])->name('import.template');
        Route::post('/import/upload', [EmployeeImportController::class, 'upload'])->name('import.upload');
        Route::post('/import/map', [EmployeeImportController::class, 'map'])->name('import.map');
        Route::post('/import/process', [EmployeeImportController::class, 'process'])->name('import.process');

        // Employee ID Card Routes (must be before {uuid} wildcard)
        Route::prefix('id-cards')->name('id-cards.')->group(function () {
            Route::get('/', [IdCardController::class, 'index'])->name('index');
            Route::post('/bulk-download', [IdCardController::class, 'bulkDownload'])->name('bulk');
            Route::get('/{uuid}', [IdCardController::class, 'show'])->name('show');
            Route::post('/{uuid}/download', [IdCardController::class, 'download'])->name('download');
        });

        Route::get('/{uuid}', [EmployeeController::class, 'show'])->name('show');
        Route::get('/{uuid}/edit', [EmployeeController::class, 'edit'])->name('edit');
        Route::put('/{uuid}', [EmployeeController::class, 'update'])->name('update');
        Route::delete('/{uuid}', [EmployeeController::class, 'destroy'])->name('destroy');
    });

    // AJAX: Get designations by department
    Route::get('/api/departments/{departmentId}/designations', [EmployeeController::class, 'getDesignations'])
        ->name('api.designations.by-department');

    /*
    |----------------------------------------------------------------------
    | Document Management
    |----------------------------------------------------------------------
    */
    Route::prefix('employees/{uuid}/documents')->name('employees.documents.')->group(function () {
        Route::get('/', [DocumentController::class, 'index'])->name('index');
        Route::post('/', [DocumentController::class, 'store'])->name('store');
    });
    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/{docUuid}/download', [DocumentController::class, 'download'])->name('download');
        Route::put('/{docUuid}', [DocumentController::class, 'update'])->name('update');
        Route::delete('/{docUuid}', [DocumentController::class, 'destroy'])->name('destroy');
        Route::post('/{docUuid}/verify', [DocumentController::class, 'verify'])->name('verify');
    });

    /*
    |----------------------------------------------------------------------
    | Reports & Export Engine
    |----------------------------------------------------------------------
    */
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/employees', [ReportController::class, 'employees'])->name('employees');
        Route::get('/attendance', [ReportController::class, 'attendance'])->name('attendance');
        Route::get('/payroll', [ReportController::class, 'payroll'])->name('payroll');
        Route::get('/leave-balances', [ReportController::class, 'leaveBalances'])->name('leave-balances');
    });

    /*
    |----------------------------------------------------------------------
    | Attendance Management
    |----------------------------------------------------------------------
    */
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::get('/monthly', [AttendanceController::class, 'monthly'])->name('monthly');
        Route::post('/manual', [AttendanceController::class, 'manualEntry'])->name('manual');

        // QR Scanner
        Route::get('/qr-scanner', [QrScannerController::class, 'index'])->name('qr-scanner');
        Route::post('/qr-scan', [QrScannerController::class, 'scan'])->name('qr-scan');
    });

    /*
    |----------------------------------------------------------------------
    | Shift Management
    |----------------------------------------------------------------------
    |*/
    Route::prefix('shifts')->name('shifts.')->group(function () {
        Route::get('/', [ShiftController::class, 'index'])->name('index');
        Route::post('/', [ShiftController::class, 'store'])->name('store');
        Route::put('/{uuid}', [ShiftController::class, 'update'])->name('update');
        Route::delete('/{uuid}', [ShiftController::class, 'destroy'])->name('destroy');
        Route::post('/{employeeUuid}/assign', [ShiftController::class, 'assign'])->name('assign');
    });

    /*
    |----------------------------------------------------------------------
    | Leave Management
    |----------------------------------------------------------------------
    */
    Route::prefix('leaves')->name('leaves.')->group(function () {
        Route::get('/', [LeaveRequestController::class, 'index'])->name('index');
        Route::get('/create', [LeaveRequestController::class, 'create'])->name('create');
        Route::post('/', [LeaveRequestController::class, 'store'])->name('store');
        Route::post('/{uuid}/approve', [LeaveRequestController::class, 'approve'])->name('approve');
        Route::post('/{uuid}/reject', [LeaveRequestController::class, 'reject'])->name('reject');
        Route::post('/{uuid}/cancel', [LeaveRequestController::class, 'cancel'])->name('cancel');
        Route::post('/calculate-days', [LeaveRequestController::class, 'calculateDays'])->name('calculate-days');
    });

    /*
    |----------------------------------------------------------------------
    | Holiday Management
    |----------------------------------------------------------------------
    |*/
    Route::prefix('holidays')->name('holidays.')->group(function () {
        Route::get('/', [HolidayController::class, 'index'])->name('index');
        Route::post('/', [HolidayController::class, 'store'])->name('store');
        Route::delete('/{uuid}', [HolidayController::class, 'destroy'])->name('destroy');
    });

    /*
    |----------------------------------------------------------------------
    | Payroll Management
    |----------------------------------------------------------------------
    */
    Route::prefix('payroll')->name('payroll.')->group(function () {
        Route::get('/', [PayrollController::class, 'index'])->name('index');
        Route::post('/generate', [PayrollController::class, 'generate'])->name('generate');
        Route::get('/{uuid}', [PayrollController::class, 'show'])->name('show');
        Route::post('/{uuid}/lock', [PayrollController::class, 'lock'])->name('lock');
        Route::get('/payslip/view', [PayrollController::class, 'payslip'])->name('payslip');
        Route::post('/payslip/download', [PayrollController::class, 'downloadPayslip'])->name('payslip.download');
    });

    /*
    |----------------------------------------------------------------------
    | Salary Structure Builder
    |----------------------------------------------------------------------
    */
    Route::prefix('salary-structures')->name('salary-structures.')->group(function () {
        Route::get('/', [SalaryStructureController::class, 'index'])->name('index');
        Route::post('/', [SalaryStructureController::class, 'store'])->name('store');
        Route::get('/{uuid}', [SalaryStructureController::class, 'show'])->name('show');
        Route::put('/{uuid}', [SalaryStructureController::class, 'update'])->name('update');
        Route::delete('/{uuid}', [SalaryStructureController::class, 'destroy'])->name('destroy');
        Route::post('/preview', [SalaryStructureController::class, 'preview'])->name('preview');
        Route::post('/assign', [SalaryStructureController::class, 'assign'])->name('assign');
    });
});


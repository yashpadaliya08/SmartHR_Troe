# SmartHR — Complete Project Context File
> **Generated:** 2026-05-20 | **For:** Frontend Development Handoff to Gemini

---

## 1. PROJECT OVERVIEW

**Project Name:** SmartHR  
**Company:** Troe System  
**Type:** Enterprise-level HRMS (Human Resource Management System)  
**Tech Stack:** Laravel 12 + PHP 8.2 + MySQL + Blade + Bootstrap 5 + jQuery/AJAX + ApexCharts

### Architecture Principles
- Clean Architecture (Service → Repository → Model)
- Service Pattern + Repository Pattern
- Form Request Validation
- RESTful routing with UUID-based public URLs
- Spatie Permission for RBAC (6 roles, 32 permissions)
- Enum-driven status/type management

---

## 2. DATABASE & AUTH

**Database:** MySQL — `SmartHR` (root, no password)  
**Fiscal Year:** April–March (India)  
**Currency:** INR (₹)  
**Employee Code Format:** `TEMP-YYYY-NNNN` (e.g., TEMP-2026-0001)

### Login Credentials
| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@troesystem.com | admin123 |
| HR Manager | hr@troesystem.com | hr123456 |

### Roles & Permissions (6 roles, 32 permissions)
- `super_admin` — Full access to everything
- `hr_manager` — Manage employees, attendance, leave, payroll, docs
- `department_manager` — View employees, approve leaves, view attendance
- `accountant` — Payroll processing, salary view, reports
- `employee` — Self-service (attendance, leave, payslip, docs)
- `recruiter` — Basic view access

---

## 3. SEEDED MASTER DATA

| Entity | Count | Examples |
|--------|-------|---------|
| Departments | 8 | Human Resources, Engineering, Finance, Marketing, Sales, Operations, IT Support, Administration |
| Designations | 12 | CEO, CTO, VP Engineering, Senior Manager, Manager, Team Lead, Senior Developer, Developer, Junior Developer, HR Executive, Accountant, Intern |
| Leave Types | 7 | Earned Leave (15d), Casual Leave (12d), Sick Leave (12d), Maternity (182d), Paternity (15d), Compensatory Off, Loss of Pay |
| Shifts | 4 | General (9-18), Morning (6-14), Evening (14-22), Night (22-6) |
| Salary Components | 9 | Basic, HRA (40% of Basic), DA (10%), Conveyance ₹1600, Medical ₹1250, Special Allowance, PF (12%), ESI (0.75%), Professional Tax ₹200 |
| Holidays | 7 | Republic Day, Holi, Good Friday, Independence Day, Gandhi Jayanti, Diwali, Christmas (2026) |
| Settings | 7 | Company name, app name, currency, standard hours, grace period, pay day |

---

## 4. COMPLETE FILE STRUCTURE

```
c:\Users\Lenovo\Desktop\hra\
├── app/
│   ├── Enums/
│   │   ├── AttendanceSource.php      — QR_SCAN, MANUAL, SYSTEM, BIOMETRIC [label()]
│   │   ├── AttendanceStatus.php      — PRESENT, ABSENT, HALF_DAY, LATE, ON_LEAVE, HOLIDAY, WEEKEND [label(), color()]
│   │   ├── EmploymentStatus.php      — ACTIVE, ON_LEAVE, PROBATION, TERMINATED, RESIGNED, RETIRED [label(), color()]
│   │   ├── EmploymentType.php        — FULL_TIME, PART_TIME, CONTRACT, INTERN [label()]
│   │   ├── Gender.php                — MALE, FEMALE, OTHER [label()]
│   │   ├── LeaveStatus.php           — PENDING, APPROVED, REJECTED, CANCELLED [label(), color()]
│   │   ├── PayrollStatus.php         — DRAFT, PROCESSING, COMPUTED, REVIEWED, LOCKED, DISBURSED [label(), color()]
│   │   └── TaskStatus.php            — PENDING, IN_PROGRESS, COMPLETED, CANCELLED [label(), color()]
│   │
│   ├── Exceptions/
│   │   ├── BusinessLogicException.php
│   │   ├── InsufficientLeaveBalanceException.php
│   │   └── PayrollLockedException.php
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php              — showLoginForm(), login(), logout()
│   │   │   ├── Dashboard/
│   │   │   │   └── DashboardController.php           — index() [stats aggregation]
│   │   │   ├── Employee/
│   │   │   │   ├── DepartmentController.php          — index(), store(), update(), destroy()
│   │   │   │   ├── DesignationController.php         — index(), store(), update(), destroy()
│   │   │   │   └── EmployeeController.php            — index(), create(), store(), show(), edit(), update(), destroy(), getDesignations()
│   │   │   ├── Attendance/
│   │   │   │   ├── AttendanceController.php          — index(), monthly(), manualEntry()
│   │   │   │   └── QrScannerController.php           — index(), scan()
│   │   │   ├── Leave/
│   │   │   │   └── LeaveRequestController.php        — index(), create(), store(), approve(), reject(), cancel(), calculateDays()
│   │   │   └── Payroll/
│   │   │       └── PayrollController.php             — index(), show(), generate(), lock(), payslip()
│   │   │
│   │   └── Requests/
│   │       ├── Employee/
│   │       │   ├── StoreEmployeeRequest.php
│   │       │   └── UpdateEmployeeRequest.php
│   │       └── Leave/
│   │           └── StoreLeaveRequestRequest.php
│   │
│   ├── Interfaces/
│   │   └── Repositories/
│   │       └── BaseRepositoryInterface.php
│   │
│   ├── Models/
│   │   ├── User.php                    — HasRoles, HasUuid, employee(), avatarUrl accessor
│   │   ├── Employee.php                — Full relationships (dept, desig, manager, bank, edu, exp, contacts, timeline, attendance, leave, payroll, docs)
│   │   ├── Department.php              — Hierarchical (parent/children), head employee
│   │   ├── Designation.php             — Linked to department
│   │   ├── EmployeeBankDetail.php      — Encrypted account_number
│   │   ├── EmployeeEducation.php
│   │   ├── EmployeeExperience.php
│   │   ├── EmployeeEmergencyContact.php
│   │   ├── EmployeeTimeline.php        — event_type, color/icon accessors
│   │   ├── EmployeeSalary.php          — base_salary, effective dates, components
│   │   ├── EmployeeShift.php           — Pivot model
│   │   ├── Shift.php                   — working_hours accessor (handles night shifts)
│   │   ├── Attendance.php              — Enum casts, date/month scopes
│   │   ├── AttendanceLog.php           — Raw scan logs
│   │   ├── LeaveType.php               — India-specific config (carry forward, encashable, gender-specific)
│   │   ├── LeaveBalance.php            — recalculate() method
│   │   ├── LeaveRequest.php            — Approval workflow, SoftDeletes
│   │   ├── Holiday.php                 — upcoming() scope
│   │   ├── SalaryStructure.php         — Components via pivot
│   │   ├── SalaryComponent.php         — earning/deduction scopes, calculation_type
│   │   ├── Payroll.php                 — period accessor, month_name accessor
│   │   ├── PayrollItem.php             — Per-employee line items
│   │   ├── PayrollItemComponent.php    — Breakdown per component
│   │   ├── TaxSlab.php                 — Indian tax slabs
│   │   ├── Document.php                — Polymorphic (morphTo), file_size_formatted accessor
│   │   ├── DocumentCategory.php
│   │   ├── Setting.php                 — Static getValue/setValue helpers
│   │   ├── FiscalYear.php              — Static current() helper
│   │   ├── AuditLog.php                — Polymorphic auditable
│   │   ├── NotificationTemplate.php    — render() with placeholders
│   │   └── NotificationPreference.php
│   │
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   └── RepositoryServiceProvider.php
│   │
│   ├── Repositories/
│   │   ├── BaseRepository.php          — CRUD, findByUuid, findByUuidOrFail, count
│   │   ├── DepartmentRepository.php    — getActive, getHierarchy, paginateWithRelations
│   │   ├── DesignationRepository.php   — getActive, getByDepartment
│   │   ├── EmployeeRepository.php      — getNextEmployeeCode, findByQrData, getWithFullProfile, countByStatus/Dept
│   │   ├── AttendanceRepository.php    — findByEmployeeAndDate, getMonthlyStats, getTodayStats
│   │   ├── LeaveRepository.php         — getBalance, initializeBalances, hasOverlap
│   │   └── PayrollRepository.php       — findByPeriod, getEmployeePayrollHistory, isLocked
│   │
│   ├── Services/
│   │   ├── DepartmentService.php
│   │   ├── DesignationService.php
│   │   ├── EmployeeService.php         — create (user+employee+QR+timeline), update (tracks changes), delete
│   │   ├── QrCodeService.php           — generateForEmployee, validateQrData, regenerate
│   │   ├── AttendanceService.php       — processQrScan, checkIn/checkOut (late, OT, early departure), manualEntry
│   │   ├── LeaveService.php            — applyLeave, approve, reject, cancel (balance mgmt), calculateLeaveDays
│   │   └── PayrollService.php          — generate (attendance-based pro-rating), calculateMonthlyTax (Indian slabs + 4% cess), lock, getPayslip
│   │
│   └── Traits/
│       ├── HasUuid.php                 — Auto-generates UUID on creating
│       ├── Auditable.php               — Auto-logs create/update/delete to audit_logs
│       └── Filterable.php              — search() + filter() scopes
│
├── config/
│   └── smarthr.php                     — Company config, employee code format, fiscal year, attendance, payroll settings
│
├── database/
│   ├── migrations/                     — 12 migration files (54+ tables)
│   └── seeders/
│       ├── DatabaseSeeder.php          — Master seeder (calls RolePermissionSeeder, creates all master data)
│       └── RolePermissionSeeder.php    — 6 roles, 32 permissions
│
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php              — Master layout (sidebar + topbar + main content area)
│   │   └── auth.blade.php             — Auth layout (centered card on gradient background)
│   ├── auth/
│   │   └── login.blade.php            — Login page
│   ├── dashboard.blade.php            — Dashboard with stat cards + ApexCharts
│   ├── employees/
│   │   ├── index.blade.php            — Employee list with filters
│   │   ├── create.blade.php           — Employee creation form (AJAX designation loader)
│   │   ├── show.blade.php             — Employee profile (tabs: Personal, Bank, Education, Experience, Emergency, Timeline)
│   │   └── edit.blade.php             — Employee edit form
│   ├── departments/
│   │   └── index.blade.php            — Department list + modal CRUD
│   ├── designations/
│   │   └── index.blade.php            — Designation list + modal CRUD
│   ├── attendance/
│   │   ├── index.blade.php            — Daily attendance view with stats
│   │   ├── monthly.blade.php          — Monthly report with employee filter
│   │   └── qr-scanner.blade.php       — QR scanner (webcam + manual input)
│   ├── leaves/
│   │   ├── index.blade.php            — Leave request list with approve/reject
│   │   └── create.blade.php           — Leave application form with balance display
│   └── payroll/
│       ├── index.blade.php            — Payroll list with generate modal
│       ├── show.blade.php             — Payroll detail (per-employee breakdown)
│       └── payslip.blade.php          — Individual payslip (printable)
│
├── routes/
│   └── web.php                        — 41 routes (Auth, Dashboard, Depts, Desigs, Employees, Attendance, QR, Leave, Payroll)
│
├── .env                               — DB: SmartHR, root, no password
├── bootstrap/providers.php            — AppServiceProvider + RepositoryServiceProvider
└── public/storage → storage/app/public
```

---

## 5. ROUTES REFERENCE

### Auth
| Method | URI | Name | Controller |
|--------|-----|------|------------|
| GET | /login | login | LoginController@showLoginForm |
| POST | /login | — | LoginController@login |
| POST | /logout | logout | LoginController@logout |

### Dashboard
| Method | URI | Name | Controller |
|--------|-----|------|------------|
| GET | / | dashboard | DashboardController@index |

### Departments
| Method | URI | Name | Controller |
|--------|-----|------|------------|
| GET | /departments | departments.index | DepartmentController@index |
| POST | /departments | departments.store | DepartmentController@store |
| PUT | /departments/{uuid} | departments.update | DepartmentController@update |
| DELETE | /departments/{uuid} | departments.destroy | DepartmentController@destroy |

### Designations
| Method | URI | Name | Controller |
|--------|-----|------|------------|
| GET | /designations | designations.index | DesignationController@index |
| POST | /designations | designations.store | DesignationController@store |
| PUT | /designations/{uuid} | designations.update | DesignationController@update |
| DELETE | /designations/{uuid} | designations.destroy | DesignationController@destroy |

### Employees
| Method | URI | Name | Controller |
|--------|-----|------|------------|
| GET | /employees | employees.index | EmployeeController@index |
| GET | /employees/create | employees.create | EmployeeController@create |
| POST | /employees | employees.store | EmployeeController@store |
| GET | /employees/{uuid} | employees.show | EmployeeController@show |
| GET | /employees/{uuid}/edit | employees.edit | EmployeeController@edit |
| PUT | /employees/{uuid} | employees.update | EmployeeController@update |
| DELETE | /employees/{uuid} | employees.destroy | EmployeeController@destroy |
| GET | /api/departments/{id}/designations | api.designations.by-department | EmployeeController@getDesignations |

### Attendance
| Method | URI | Name | Controller |
|--------|-----|------|------------|
| GET | /attendance | attendance.index | AttendanceController@index |
| GET | /attendance/monthly | attendance.monthly | AttendanceController@monthly |
| POST | /attendance/manual | attendance.manual | AttendanceController@manualEntry |
| GET | /attendance/qr-scanner | attendance.qr-scanner | QrScannerController@index |
| POST | /attendance/qr-scan | attendance.qr-scan | QrScannerController@scan |

### Leave
| Method | URI | Name | Controller |
|--------|-----|------|------------|
| GET | /leaves | leaves.index | LeaveRequestController@index |
| GET | /leaves/create | leaves.create | LeaveRequestController@create |
| POST | /leaves | leaves.store | LeaveRequestController@store |
| POST | /leaves/{uuid}/approve | leaves.approve | LeaveRequestController@approve |
| POST | /leaves/{uuid}/reject | leaves.reject | LeaveRequestController@reject |
| POST | /leaves/{uuid}/cancel | leaves.cancel | LeaveRequestController@cancel |
| POST | /leaves/calculate-days | leaves.calculate-days | LeaveRequestController@calculateDays |

### Payroll
| Method | URI | Name | Controller |
|--------|-----|------|------------|
| GET | /payroll | payroll.index | PayrollController@index |
| POST | /payroll/generate | payroll.generate | PayrollController@generate |
| GET | /payroll/{uuid} | payroll.show | PayrollController@show |
| POST | /payroll/{uuid}/lock | payroll.lock | PayrollController@lock |
| GET | /payroll/payslip/view | payroll.payslip | PayrollController@payslip |

---

## 6. CONTROLLER → VIEW DATA VARIABLES

### DashboardController@index → `dashboard.blade.php`
```php
$totalEmployees      // int — Employee::active()->count()
$totalDepartments    // int — Department::active()->count()
$attendanceToday     // array — ['present'=>0, 'absent'=>0, 'late'=>0, 'on_leave'=>0]
$pendingLeaves       // int — LeaveRequest::pending()->count()
$employeesByDepartment // array — ['Engineering'=>5, 'HR'=>3, ...]
$employeesByStatus   // array — ['active'=>10, 'probation'=>2, ...]
$recentActivities    // Collection<AuditLog> — with('user'), latest 10
$upcomingHolidays    // Collection<Holiday> — upcoming, limit 5
$myAttendance        // array (if employee) — monthly stats for current user
$myLeaveBalances     // Collection<LeaveBalance> (if employee)
```

### EmployeeController@index → `employees/index.blade.php`
```php
$employees    // LengthAwarePaginator<Employee> — with department, designation, user
$departments  // Collection<Department> — for filter dropdown
```

### EmployeeController@create → `employees/create.blade.php`
```php
$departments   // Collection<Department>
$designations  // Collection<Designation>
$managers      // Collection<Employee> — active employees for reporting manager
```

### EmployeeController@show → `employees/show.blade.php`
```php
$employee  // Employee — with ALL relationships loaded (user, dept, desig, manager, bankDetails, education, experiences, emergencyContacts, timeline, currentShift.shift, currentSalary.salaryStructure, documents.category)
```

### EmployeeController@edit → `employees/edit.blade.php`
```php
$employee      // Employee — full profile
$departments   // Collection<Department>
$designations  // Collection<Designation>
$managers      // Collection<Employee>
```

### DepartmentController@index → `departments/index.blade.php`
```php
$departments  // LengthAwarePaginator<Department> — with parent, head, employees_count
```

### DesignationController@index → `designations/index.blade.php`
```php
$designations  // LengthAwarePaginator<Designation> — with department, employees_count
```

### AttendanceController@index → `attendance/index.blade.php`
```php
$attendances   // Collection<Attendance> — with employee.department, employee.designation
$departments   // Collection<Department> — for filter
$stats         // array — ['present'=>0, 'absent'=>0, 'late'=>0, 'on_leave'=>0]
$date          // string — 'Y-m-d'
```

### AttendanceController@monthly → `attendance/monthly.blade.php`
```php
$employees     // Collection<Employee> — active, for dropdown
$attendances   // Collection<Attendance> — monthly records (empty if no employee selected)
$stats         // array — monthly stats (empty if no employee selected)
$month         // int
$year          // int
$employeeId    // int|null
```

### LeaveRequestController@index → `leaves/index.blade.php`
```php
$leaves      // LengthAwarePaginator<LeaveRequest> — with employee, leaveType, approvedByUser
$leaveTypes  // Collection<LeaveType>
```

### LeaveRequestController@create → `leaves/create.blade.php`
```php
$leaveTypes  // Collection<LeaveType>
$balances    // Collection<LeaveBalance> — with leaveType (current user's balances)
```

### PayrollController@index → `payroll/index.blade.php`
```php
$payrolls  // LengthAwarePaginator<Payroll> — withCount items
```

### PayrollController@show → `payroll/show.blade.php`
```php
$payroll  // Payroll model
$items    // Collection<PayrollItem> — with employee.department, employee.designation, components.salaryComponent
```

### PayrollController@payslip → `payroll/payslip.blade.php`
```php
$payslip  // PayrollItem — with employee.department, employee.designation, components.salaryComponent, payroll
```

---

## 7. ENUM METHODS AVAILABLE IN VIEWS

All enums have `->value` (string), `->label()` (display name), and most have `->color()` (Bootstrap color class).

| Enum | Values | Has color() |
|------|--------|-------------|
| EmploymentStatus | active, on_leave, probation, terminated, resigned, retired | ✅ success, warning, info, danger, secondary, dark |
| EmploymentType | full_time, part_time, contract, intern | ❌ |
| Gender | male, female, other | ❌ |
| AttendanceStatus | present, absent, half_day, late, on_leave, holiday, weekend | ✅ success, danger, warning, orange, info, primary, secondary |
| AttendanceSource | qr_scan, manual, system, biometric | ❌ |
| LeaveStatus | pending, approved, rejected, cancelled | ✅ warning, success, danger, secondary |
| PayrollStatus | draft, processing, computed, reviewed, locked, disbursed | ✅ secondary, info, primary, warning, dark, success |

---

## 8. MODEL ACCESSORS AVAILABLE IN VIEWS

| Model | Accessor | Returns |
|-------|----------|---------|
| Employee | `$emp->full_name` | "First Last" |
| Employee | `$emp->profile_photo_url` | URL to photo or fallback avatar |
| User | `$user->avatar_url` | URL to avatar or fallback |
| Payroll | `$payroll->period` | "May 2026" |
| Payroll | `$payroll->month_name` | "May" |
| EmployeeTimeline | `$event->color` | Bootstrap color string |
| EmployeeTimeline | `$event->icon` | Bootstrap icon class |
| Document | `$doc->file_size_formatted` | "1.5 MB" |
| Document | `$doc->is_expired` | boolean |
| Shift | `$shift->working_hours` | float (hours excluding break) |

---

## 9. AJAX ENDPOINTS FOR FRONTEND

| Endpoint | Method | Purpose | Request | Response |
|----------|--------|---------|---------|----------|
| `/api/departments/{id}/designations` | GET | Load designations when department changes | — | `{success, data: [{id, name, code}]}` |
| `/attendance/qr-scan` | POST | Process QR code scan | `{qr_data}` | `{success, type, message, employee, attendance}` |
| `/leaves/calculate-days` | POST | Calculate leave days (excludes weekends) | `{start_date, end_date, is_half_day}` | `{success, days}` |
| `/leaves/{uuid}/approve` | POST | Approve leave | — | `{success, message, data}` |
| `/leaves/{uuid}/reject` | POST | Reject leave | `{rejection_reason}` | `{success, message, data}` |
| `/leaves/{uuid}/cancel` | POST | Cancel leave | — | `{success, message}` |
| `/payroll/{uuid}/lock` | POST | Lock payroll | — | `{success, message}` |

---

## 10. WHAT IS REMAINING (Phase 1)

### Frontend Polish Needed (All views exist but need premium design):
1. **All 17 Blade views** need premium UI/UX polish
2. **Responsive design** testing and fixes
3. **DataTables** integration with server-side for employee/attendance tables
4. **Form validation** feedback (client-side + server error display)
5. **Loading states** for AJAX operations
6. **Confirmation modals** (instead of browser confirm())
7. **Toast notifications** polish
8. **Print styles** for payslip
9. **Dark mode** toggle (optional)

### Backend Items Remaining (Phase 2+):
- Employee document upload/management module
- Reports & analytics module with export (Excel/PDF)
- Employee self-service portal
- Email notifications (use NotificationTemplate model)
- Password reset flow
- Employee ID card generation (PDF)
- Bulk operations (import/export employees)
- API endpoints for mobile app (Sanctum already installed)
- Performance/appraisal module
- Recruitment module
- Training module
- Asset management module
- Helpdesk/ticketing module
- Announcement module
- Organization chart

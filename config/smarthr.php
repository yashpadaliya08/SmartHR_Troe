<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Company Configuration
    |--------------------------------------------------------------------------
    */
    'company_name' => env('SMARTHR_COMPANY_NAME', 'Troe System'),
    'app_name' => env('APP_NAME', 'SmartHR'),
    'currency' => env('SMARTHR_CURRENCY', 'INR'),
    'currency_symbol' => '₹',

    /*
    |--------------------------------------------------------------------------
    | Employee Code Configuration
    |--------------------------------------------------------------------------
    | Format: PREFIX-YYYY-NNNN (e.g., TEMP-2026-0001)
    | prefix: Company prefix (T for Troe + EMP)
    | padding: Number of digits for sequence
    */
    'employee_code' => [
        'prefix' => env('SMARTHR_EMPLOYEE_CODE_PREFIX', 'TEMP'),
        'padding' => 4,
    ],

    /*
    |--------------------------------------------------------------------------
    | Fiscal Year Configuration
    |--------------------------------------------------------------------------
    | start_month: 4 = April (India standard)
    */
    'fiscal_year' => [
        'start_month' => (int) env('SMARTHR_FISCAL_YEAR_START', 4),
    ],

    /*
    |--------------------------------------------------------------------------
    | Attendance Configuration
    |--------------------------------------------------------------------------
    */
    'attendance' => [
        'qr_cooldown_seconds' => 30,
        'auto_checkout_hours' => 12,
        'standard_hours' => 8,
        'overtime_threshold_hours' => 8,
        'late_threshold_minutes' => 15,
    ],

    /*
    |--------------------------------------------------------------------------
    | Leave Configuration
    |--------------------------------------------------------------------------
    */
    'leave' => [
        'max_carry_forward_days' => 10,
        'sandwich_rule' => true, // Count weekends between leave days
    ],

    /*
    |--------------------------------------------------------------------------
    | Payroll Configuration
    |--------------------------------------------------------------------------
    */
    'payroll' => [
        'pay_day' => 1, // Day of month for salary credit
        'lock_before_days' => 3, // Lock payroll X days before pay day
    ],

    /*
    |--------------------------------------------------------------------------
    | Upload Configuration
    |--------------------------------------------------------------------------
    */
    'uploads' => [
        'profile_photo_max_size' => 2048, // KB
        'document_max_size' => 5120, // KB
        'allowed_document_types' => ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'],
        'allowed_image_types' => ['jpg', 'jpeg', 'png', 'webp'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */
    'per_page' => 15,
];

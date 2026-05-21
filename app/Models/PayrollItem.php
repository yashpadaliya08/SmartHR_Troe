<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class PayrollItem extends Model
{
    use HasUuid;

    protected $fillable = [
        'payroll_id', 'employee_id', 'working_days', 'present_days',
        'leave_days', 'overtime_hours', 'base_salary', 'gross_salary',
        'total_deductions', 'net_salary', 'tax_amount', 'status',
    ];

    protected $casts = [
        'working_days' => 'decimal:2',
        'present_days' => 'decimal:2',
        'leave_days' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'base_salary' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'tax_amount' => 'decimal:2',
    ];

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function components()
    {
        return $this->hasMany(PayrollItemComponent::class);
    }

    public function earnings()
    {
        return $this->components()->where('type', 'earning');
    }

    public function deductions()
    {
        return $this->components()->where('type', 'deduction');
    }
}

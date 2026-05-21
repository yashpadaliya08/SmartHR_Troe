<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollItemComponent extends Model
{
    protected $fillable = [
        'payroll_item_id', 'salary_component_id', 'type', 'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function payrollItem()
    {
        return $this->belongsTo(PayrollItem::class);
    }

    public function salaryComponent()
    {
        return $this->belongsTo(SalaryComponent::class);
    }
}

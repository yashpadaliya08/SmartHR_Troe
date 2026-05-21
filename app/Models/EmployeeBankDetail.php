<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class EmployeeBankDetail extends Model
{
    use HasUuid;

    protected $fillable = [
        'employee_id', 'bank_name', 'account_number', 'ifsc_code',
        'branch_name', 'account_type', 'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'account_number' => 'encrypted',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

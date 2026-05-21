<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class EmployeeExperience extends Model
{
    use HasUuid;

    protected $fillable = [
        'employee_id', 'company_name', 'designation',
        'start_date', 'end_date', 'description',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

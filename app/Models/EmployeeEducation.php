<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class EmployeeEducation extends Model
{
    use HasUuid;

    protected $table = 'employee_education';

    protected $fillable = [
        'employee_id', 'degree', 'institution', 'field_of_study',
        'start_date', 'end_date', 'grade',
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

<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use App\Enums\AttendanceSource;
use App\Traits\HasUuid;
use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasUuid, Filterable;

    protected $fillable = [
        'employee_id', 'date', 'check_in', 'check_out',
        'check_in_ip', 'check_out_ip', 'check_in_location', 'check_out_location',
        'status', 'source', 'total_hours', 'overtime_hours',
        'late_minutes', 'early_departure_minutes', 'notes', 'approved_by',
    ];

    protected $casts = [
        'date' => 'date',
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'status' => AttendanceStatus::class,
        'source' => AttendanceSource::class,
        'total_hours' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'late_minutes' => 'integer',
        'early_departure_minutes' => 'integer',
    ];

    protected array $filterable = ['employee_id', 'status', 'source', 'date'];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function logs()
    {
        return $this->hasMany(AttendanceLog::class, 'employee_id', 'employee_id')
            ->whereDate('scanned_at', $this->date);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    public function scopeForMonth($query, int $month, int $year)
    {
        return $query->whereMonth('date', $month)->whereYear('date', $year);
    }

    public function scopeForEmployee($query, int $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }
}

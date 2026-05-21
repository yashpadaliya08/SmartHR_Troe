<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasUuid;

    protected $fillable = [
        'name', 'code', 'start_time', 'end_time', 'break_duration',
        'is_night_shift', 'night_differential', 'grace_period', 'is_active',
    ];

    protected $casts = [
        'is_night_shift' => 'boolean',
        'is_active' => 'boolean',
        'night_differential' => 'decimal:2',
        'break_duration' => 'integer',
        'grace_period' => 'integer',
    ];

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_shifts')
            ->withPivot('start_date', 'end_date', 'is_active')
            ->withTimestamps();
    }

    public function employeeShifts()
    {
        return $this->hasMany(EmployeeShift::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Calculate total working hours (excluding break).
     */
    public function getWorkingHoursAttribute(): float
    {
        $start = \Carbon\Carbon::parse($this->start_time);
        $end = \Carbon\Carbon::parse($this->end_time);

        if ($this->is_night_shift && $end->lt($start)) {
            $end->addDay();
        }

        $totalMinutes = $start->diffInMinutes($end) - $this->break_duration;
        return round($totalMinutes / 60, 2);
    }
}

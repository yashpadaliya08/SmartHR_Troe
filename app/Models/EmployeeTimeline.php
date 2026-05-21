<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class EmployeeTimeline extends Model
{
    use HasUuid;

    protected $table = 'employee_timeline';

    protected $fillable = [
        'employee_id', 'event_type', 'title', 'description',
        'from_value', 'to_value', 'effective_date', 'performed_by',
    ];

    protected $casts = [
        'effective_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function performedByUser()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    /**
     * Get event type badge color.
     */
    public function getColorAttribute(): string
    {
        return match ($this->event_type) {
            'promotion' => 'success',
            'transfer' => 'info',
            'designation_change' => 'primary',
            'department_change' => 'warning',
            'status_change' => 'secondary',
            'salary_revision' => 'dark',
            default => 'light',
        };
    }

    /**
     * Get event type icon.
     */
    public function getIconAttribute(): string
    {
        return match ($this->event_type) {
            'promotion' => 'bi-arrow-up-circle',
            'transfer' => 'bi-arrow-left-right',
            'designation_change' => 'bi-briefcase',
            'department_change' => 'bi-building',
            'status_change' => 'bi-toggle-on',
            'salary_revision' => 'bi-currency-rupee',
            default => 'bi-clock-history',
        };
    }
}

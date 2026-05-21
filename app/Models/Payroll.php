<?php

namespace App\Models;

use App\Enums\PayrollStatus;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasUuid;

    protected $fillable = [
        'month', 'year', 'status', 'total_employees',
        'total_gross', 'total_deductions', 'total_net',
        'processed_by', 'locked_by', 'locked_at',
    ];

    protected $casts = [
        'month' => 'integer',
        'year' => 'integer',
        'status' => PayrollStatus::class,
        'total_gross' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'total_net' => 'decimal:2',
        'locked_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(PayrollItem::class);
    }

    public function processedByUser()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function lockedByUser()
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    public function getMonthNameAttribute(): string
    {
        return date('F', mktime(0, 0, 0, $this->month, 1));
    }

    public function getPeriodAttribute(): string
    {
        return $this->month_name . ' ' . $this->year;
    }

    public function scopeForPeriod($query, int $month, int $year)
    {
        return $query->where('month', $month)->where('year', $year);
    }
}

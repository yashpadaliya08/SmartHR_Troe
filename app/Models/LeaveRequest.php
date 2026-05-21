<?php

namespace App\Models;

use App\Enums\LeaveStatus;
use App\Traits\HasUuid;
use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeaveRequest extends Model
{
    use HasUuid, Filterable, SoftDeletes;

    protected $fillable = [
        'employee_id', 'leave_type_id', 'start_date', 'end_date',
        'total_days', 'is_half_day', 'half_day_type', 'reason',
        'status', 'approved_by', 'approved_at', 'rejection_reason', 'attachment',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
        'total_days' => 'decimal:2',
        'is_half_day' => 'boolean',
        'status' => LeaveStatus::class,
    ];

    protected array $filterable = ['employee_id', 'leave_type_id', 'status'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', LeaveStatus::PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', LeaveStatus::APPROVED);
    }
}

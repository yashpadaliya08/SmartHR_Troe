<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    use HasUuid;

    protected $fillable = [
        'name', 'code', 'description', 'days_per_year', 'is_paid',
        'is_carry_forward', 'max_carry_forward', 'is_encashable',
        'requires_approval', 'is_active', 'applicable_gender', 'min_service_days',
    ];

    protected $casts = [
        'days_per_year' => 'decimal:2',
        'max_carry_forward' => 'decimal:2',
        'is_paid' => 'boolean',
        'is_carry_forward' => 'boolean',
        'is_encashable' => 'boolean',
        'requires_approval' => 'boolean',
        'is_active' => 'boolean',
        'min_service_days' => 'integer',
    ];

    public function leaveBalances()
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

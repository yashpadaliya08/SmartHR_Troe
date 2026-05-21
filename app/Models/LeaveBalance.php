<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class LeaveBalance extends Model
{
    use HasUuid;

    protected $fillable = [
        'employee_id', 'leave_type_id', 'fiscal_year',
        'entitled', 'taken', 'carry_forward', 'adjustment', 'balance',
    ];

    protected $casts = [
        'entitled' => 'decimal:2',
        'taken' => 'decimal:2',
        'carry_forward' => 'decimal:2',
        'adjustment' => 'decimal:2',
        'balance' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    /**
     * Recalculate balance.
     */
    public function recalculate(): void
    {
        $this->balance = $this->entitled + $this->carry_forward + $this->adjustment - $this->taken;
        $this->save();
    }
}

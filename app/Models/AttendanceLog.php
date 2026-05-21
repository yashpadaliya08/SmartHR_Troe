<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class AttendanceLog extends Model
{
    use HasUuid;

    protected $fillable = [
        'employee_id', 'scanned_at', 'scan_type', 'source',
        'device_info', 'ip_address', 'location', 'qr_data',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class FiscalYear extends Model
{
    use HasUuid;

    protected $fillable = ['name', 'start_date', 'end_date', 'is_current', 'is_active'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean',
        'is_active' => 'boolean',
    ];

    public static function current(): ?self
    {
        return static::where('is_current', true)->first();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

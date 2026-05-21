<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasUuid;

    protected $fillable = [
        'name', 'date', 'type', 'is_recurring', 'description',
    ];

    protected $casts = [
        'date' => 'date',
        'is_recurring' => 'boolean',
    ];

    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now())->orderBy('date');
    }

    public function scopeForYear($query, int $year)
    {
        return $query->whereYear('date', $year);
    }
}

<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class SalaryComponent extends Model
{
    use HasUuid;

    protected $fillable = [
        'name', 'code', 'type', 'is_taxable', 'is_fixed',
        'calculation_type', 'percentage_of', 'default_amount', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_taxable' => 'boolean',
        'is_fixed' => 'boolean',
        'is_active' => 'boolean',
        'default_amount' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public function salaryStructures()
    {
        return $this->belongsToMany(SalaryStructure::class, 'salary_structure_components')
            ->withPivot('amount', 'percentage')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeEarnings($query)
    {
        return $query->where('type', 'earning');
    }

    public function scopeDeductions($query)
    {
        return $query->where('type', 'deduction');
    }
}

<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class TaxSlab extends Model
{
    use HasUuid;

    protected $fillable = [
        'name', 'fiscal_year', 'min_income', 'max_income', 'tax_rate', 'is_active',
    ];

    protected $casts = [
        'min_income' => 'decimal:2',
        'max_income' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForFiscalYear($query, string $year)
    {
        return $query->where('fiscal_year', $year);
    }
}

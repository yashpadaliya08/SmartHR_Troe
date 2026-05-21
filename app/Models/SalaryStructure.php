<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class SalaryStructure extends Model
{
    use HasUuid;

    protected $fillable = ['name', 'code', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function components()
    {
        return $this->belongsToMany(SalaryComponent::class, 'salary_structure_components')
            ->withPivot('amount', 'percentage')
            ->withTimestamps();
    }

    public function employeeSalaries()
    {
        return $this->hasMany(EmployeeSalary::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

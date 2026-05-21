<?php

namespace App\Models;

use App\Enums\EmploymentStatus;
use App\Enums\EmploymentType;
use App\Enums\Gender;
use App\Traits\HasUuid;
use App\Traits\Filterable;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasUuid, Filterable, Auditable, SoftDeletes;

    protected $fillable = [
        'user_id',
        'employee_code',
        'first_name',
        'last_name',
        'email',
        'personal_email',
        'phone',
        'date_of_birth',
        'gender',
        'marital_status',
        'blood_group',
        'nationality',
        'national_id',
        'department_id',
        'designation_id',
        'reporting_manager_id',
        'joining_date',
        'confirmation_date',
        'employment_type',
        'employment_status',
        'current_address',
        'permanent_address',
        'profile_photo',
        'qr_code_path',
        'qr_code_data',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'joining_date' => 'date',
        'confirmation_date' => 'date',
        'gender' => Gender::class,
        'employment_type' => EmploymentType::class,
        'employment_status' => EmploymentStatus::class,
    ];

    protected array $searchable = [
        'first_name', 'last_name', 'employee_code', 'email', 'phone',
        'department.name', 'designation.name',
    ];

    protected array $filterable = [
        'department_id', 'designation_id', 'employment_status',
        'employment_type', 'gender',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    public function reportingManager()
    {
        return $this->belongsTo(Employee::class, 'reporting_manager_id');
    }

    public function subordinates()
    {
        return $this->hasMany(Employee::class, 'reporting_manager_id');
    }

    public function bankDetails()
    {
        return $this->hasMany(EmployeeBankDetail::class);
    }

    public function primaryBankDetail()
    {
        return $this->hasOne(EmployeeBankDetail::class)->where('is_primary', true);
    }

    public function education()
    {
        return $this->hasMany(EmployeeEducation::class);
    }

    public function experiences()
    {
        return $this->hasMany(EmployeeExperience::class);
    }

    public function emergencyContacts()
    {
        return $this->hasMany(EmployeeEmergencyContact::class);
    }

    public function timeline()
    {
        return $this->hasMany(EmployeeTimeline::class)->orderByDesc('effective_date');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function currentShift()
    {
        return $this->hasOne(EmployeeShift::class)->where('is_active', true);
    }

    public function shifts()
    {
        return $this->belongsToMany(Shift::class, 'employee_shifts')
            ->withPivot('start_date', 'end_date', 'is_active')
            ->withTimestamps();
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function leaveBalances()
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function salaries()
    {
        return $this->hasMany(EmployeeSalary::class);
    }

    public function currentSalary()
    {
        return $this->hasOne(EmployeeSalary::class)->where('is_active', true);
    }

    public function payrollItems()
    {
        return $this->hasMany(PayrollItem::class);
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('employment_status', EmploymentStatus::ACTIVE);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->profile_photo) {
            return asset('storage/' . $this->profile_photo);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->full_name) . '&background=4f46e5&color=fff';
    }
}

<?php

namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-employees');
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'personal_email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            'blood_group' => 'nullable|string|max:5',
            'nationality' => 'nullable|string|max:100',
            'national_id' => 'nullable|string|max:50',
            'department_id' => 'required|exists:departments,id',
            'designation_id' => 'required|exists:designations,id',
            'reporting_manager_id' => 'nullable|exists:employees,id',
            'joining_date' => 'required|date',
            'confirmation_date' => 'nullable|date|after_or_equal:joining_date',
            'employment_type' => 'nullable|in:full_time,part_time,contract,intern',
            'employment_status' => 'nullable|in:active,probation',
            'current_address' => 'nullable|string|max:500',
            'permanent_address' => 'nullable|string|max:500',
            'profile_photo' => 'nullable|image|max:2048',
            'password' => 'nullable|string|min:8',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'An account with this email already exists.',
            'department_id.exists' => 'Selected department does not exist.',
            'designation_id.exists' => 'Selected designation does not exist.',
        ];
    }
}

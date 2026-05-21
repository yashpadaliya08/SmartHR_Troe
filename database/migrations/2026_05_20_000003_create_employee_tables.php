<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('employee_code', 20)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email')->nullable();
            $table->string('personal_email')->nullable();
            $table->string('phone', 20)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->nullable();
            $table->string('blood_group', 5)->nullable();
            $table->string('nationality', 100)->nullable();
            $table->string('national_id', 50)->nullable();
            $table->foreignId('department_id')->constrained('departments');
            $table->foreignId('designation_id')->constrained('designations');
            $table->unsignedBigInteger('reporting_manager_id')->nullable();
            $table->date('joining_date');
            $table->date('confirmation_date')->nullable();
            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'intern'])->default('full_time');
            $table->enum('employment_status', ['active', 'on_leave', 'probation', 'terminated', 'resigned', 'retired'])->default('active');
            $table->text('current_address')->nullable();
            $table->text('permanent_address')->nullable();
            $table->string('profile_photo')->nullable();
            $table->string('qr_code_path')->nullable();
            $table->string('qr_code_data')->unique()->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('reporting_manager_id')->references('id')->on('employees')->nullOnDelete();
            $table->index('department_id');
            $table->index('designation_id');
            $table->index('employment_status');
            $table->index('employee_code');
        });

        Schema::create('employee_bank_details', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('bank_name');
            $table->string('account_number', 50);
            $table->string('ifsc_code', 20);
            $table->string('branch_name')->nullable();
            $table->enum('account_type', ['savings', 'current'])->default('savings');
            $table->boolean('is_primary')->default(true);
            $table->timestamps();
        });

        Schema::create('employee_education', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('degree');
            $table->string('institution');
            $table->string('field_of_study')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('grade', 50)->nullable();
            $table->timestamps();
        });

        Schema::create('employee_experiences', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('company_name');
            $table->string('designation');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('employee_emergency_contacts', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('name');
            $table->string('relationship', 100);
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_primary')->default(true);
            $table->timestamps();
        });

        Schema::create('employee_timeline', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->enum('event_type', [
                'promotion', 'transfer', 'designation_change',
                'department_change', 'status_change', 'salary_revision'
            ]);
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('from_value')->nullable();
            $table->string('to_value')->nullable();
            $table->date('effective_date');
            $table->foreignId('performed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('employee_id');
            $table->index('event_type');
        });

        // Add head_employee_id FK to departments now that employees table exists
        Schema::table('departments', function (Blueprint $table) {
            $table->foreign('head_employee_id')->references('id')->on('employees')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropForeign(['head_employee_id']);
        });
        Schema::dropIfExists('employee_timeline');
        Schema::dropIfExists('employee_emergency_contacts');
        Schema::dropIfExists('employee_experiences');
        Schema::dropIfExists('employee_education');
        Schema::dropIfExists('employee_bank_details');
        Schema::dropIfExists('employees');
    }
};

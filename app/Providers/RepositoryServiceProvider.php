<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\{
    DepartmentRepository,
    DesignationRepository,
    EmployeeRepository,
    AttendanceRepository,
    LeaveRepository,
    PayrollRepository
};

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DepartmentRepository::class);
        $this->app->bind(DesignationRepository::class);
        $this->app->bind(EmployeeRepository::class);
        $this->app->bind(AttendanceRepository::class);
        $this->app->bind(LeaveRepository::class);
        $this->app->bind(PayrollRepository::class);
    }

    public function boot(): void
    {
        //
    }
}

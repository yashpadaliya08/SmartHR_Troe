<?php

namespace App\Repositories;

use App\Models\Shift;

class ShiftRepository extends BaseRepository
{
    public function __construct(Shift $model)
    {
        parent::__construct($model);
    }

    /**
     * Get all shifts with employee assignment count.
     */
    public function getWithEmployeeCounts()
    {
        return $this->model->withCount(['employees' => function ($query) {
            $query->where('employee_shifts.is_active', true);
        }])->get();
    }
}

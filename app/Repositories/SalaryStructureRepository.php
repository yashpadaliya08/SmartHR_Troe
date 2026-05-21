<?php

namespace App\Repositories;

use App\Models\SalaryStructure;

class SalaryStructureRepository extends BaseRepository
{
    public function __construct(SalaryStructure $model)
    {
        parent::__construct($model);
    }

    /**
     * Get active salary structures with components and employee count.
     */
    public function getActiveWithComponents()
    {
        return $this->model->active()
            ->with(['components' => function ($query) {
                $query->orderBy('sort_order', 'asc');
            }])
            ->withCount('employeeSalaries')
            ->get();
    }

    /**
     * Get paginated structures.
     */
    public function paginateWithRelations(int $perPage = 15)
    {
        return $this->model->with(['components' => function ($query) {
                $query->orderBy('sort_order', 'asc');
            }])
            ->withCount('employeeSalaries')
            ->orderBy('name')
            ->paginate($perPage);
    }
}

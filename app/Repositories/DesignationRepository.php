<?php

namespace App\Repositories;

use App\Models\Designation;

class DesignationRepository extends BaseRepository
{
    public function __construct(Designation $model)
    {
        parent::__construct($model);
    }

    public function getActive()
    {
        return $this->model->active()->with('department')->orderBy('name')->get();
    }

    public function getByDepartment(int $departmentId)
    {
        return $this->model->active()->where('department_id', $departmentId)->orderBy('name')->get();
    }

    public function paginateWithRelations(int $perPage = 15, ?string $search = null)
    {
        $query = $this->model->with('department')->withCount('employees');

        if ($search) {
            $query->search($search);
        }

        return $query->orderBy('name')->paginate($perPage);
    }
}

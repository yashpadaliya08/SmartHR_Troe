<?php

namespace App\Repositories;

use App\Models\Department;

class DepartmentRepository extends BaseRepository
{
    public function __construct(Department $model)
    {
        parent::__construct($model);
    }

    public function getActive()
    {
        return $this->model->active()->with('parent', 'head')->orderBy('name')->get();
    }

    public function getHierarchy()
    {
        return $this->model->active()->root()->with('children.children')->orderBy('name')->get();
    }

    public function paginateWithRelations(int $perPage = 15, ?string $search = null)
    {
        $query = $this->model->with('parent', 'head')
            ->withCount('employees');

        if ($search) {
            $query->search($search);
        }

        return $query->orderBy('name')->paginate($perPage);
    }
}

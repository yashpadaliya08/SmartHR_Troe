<?php

namespace App\Services;

use App\Repositories\DepartmentRepository;

class DepartmentService
{
    public function __construct(
        protected DepartmentRepository $departmentRepo
    ) {}

    public function getAllActive()
    {
        return $this->departmentRepo->getActive();
    }

    public function getHierarchy()
    {
        return $this->departmentRepo->getHierarchy();
    }

    public function paginate(int $perPage = 15, ?string $search = null)
    {
        return $this->departmentRepo->paginateWithRelations($perPage, $search);
    }

    public function findByUuid(string $uuid)
    {
        return $this->departmentRepo->findByUuidOrFail($uuid);
    }

    public function create(array $data)
    {
        return $this->departmentRepo->create($data);
    }

    public function update(string $uuid, array $data)
    {
        $department = $this->departmentRepo->findByUuidOrFail($uuid);
        return $this->departmentRepo->update($department->id, $data);
    }

    public function delete(string $uuid): bool
    {
        $department = $this->departmentRepo->findByUuidOrFail($uuid);
        return $this->departmentRepo->delete($department->id);
    }
}

<?php

namespace App\Services;

use App\Repositories\DesignationRepository;

class DesignationService
{
    public function __construct(
        protected DesignationRepository $designationRepo
    ) {}

    public function getAllActive()
    {
        return $this->designationRepo->getActive();
    }

    public function getByDepartment(int $departmentId)
    {
        return $this->designationRepo->getByDepartment($departmentId);
    }

    public function paginate(int $perPage = 15, ?string $search = null)
    {
        return $this->designationRepo->paginateWithRelations($perPage, $search);
    }

    public function findByUuid(string $uuid)
    {
        return $this->designationRepo->findByUuidOrFail($uuid);
    }

    public function create(array $data)
    {
        return $this->designationRepo->create($data);
    }

    public function update(string $uuid, array $data)
    {
        $designation = $this->designationRepo->findByUuidOrFail($uuid);
        return $this->designationRepo->update($designation->id, $data);
    }

    public function delete(string $uuid): bool
    {
        $designation = $this->designationRepo->findByUuidOrFail($uuid);
        return $this->designationRepo->delete($designation->id);
    }
}

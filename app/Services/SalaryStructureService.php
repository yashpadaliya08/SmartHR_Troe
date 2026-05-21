<?php

namespace App\Services;

use App\Repositories\SalaryStructureRepository;
use App\Models\SalaryStructure;
use App\Models\SalaryComponent;
use App\Models\Employee;
use App\Models\EmployeeSalary;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SalaryStructureService
{
    public function __construct(protected SalaryStructureRepository $structureRepo)
    {}

    /**
     * Get active salary structures with components and employee count.
     */
    public function getActiveWithComponents()
    {
        return $this->structureRepo->getActiveWithComponents();
    }

    /**
     * Get paginated structures.
     */
    public function paginate(int $perPage = 15)
    {
        return $this->structureRepo->paginateWithRelations($perPage);
    }

    /**
     * Get all active salary components.
     */
    public function getAllComponents()
    {
        return SalaryComponent::active()->orderBy('sort_order', 'asc')->get();
    }

    /**
     * Create a new salary structure with component mappings.
     */
    public function create(array $data): SalaryStructure
    {
        return DB::transaction(function () use ($data) {
            // Auto-generate code if empty
            if (empty($data['code'])) {
                $data['code'] = 'STR-' . strtoupper(Str::random(5));
            }

            $structure = $this->structureRepo->create([
                'name' => $data['name'],
                'code' => $data['code'],
                'description' => $data['description'] ?? null,
                'is_active' => $data['is_active'] ?? true,
            ]);

            if (!empty($data['components'])) {
                $syncData = [];
                foreach ($data['components'] as $comp) {
                    $syncData[$comp['id']] = [
                        'amount' => $comp['amount'] ?? 0,
                        'percentage' => $comp['percentage'] ?? null,
                    ];
                }
                $structure->components()->attach($syncData);
            }

            return $structure->fresh('components');
        });
    }

    /**
     * Update an existing salary structure.
     */
    public function update(string $uuid, array $data): SalaryStructure
    {
        return DB::transaction(function () use ($uuid, $data) {
            $structure = $this->structureRepo->findByUuidOrFail($uuid);

            $structure->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'is_active' => $data['is_active'] ?? true,
            ]);

            if (isset($data['components'])) {
                $syncData = [];
                foreach ($data['components'] as $comp) {
                    $syncData[$comp['id']] = [
                        'amount' => $comp['amount'] ?? 0,
                        'percentage' => $comp['percentage'] ?? null,
                    ];
                }
                $structure->components()->sync($syncData);
            }

            return $structure->fresh('components');
        });
    }

    /**
     * Delete a salary structure.
     */
    public function delete(string $uuid): bool
    {
        $structure = $this->structureRepo->findByUuidOrFail($uuid);
        return $structure->delete();
    }

    /**
     * Calculate monthly salary components preview for a base salary (Basic).
     */
    public function calculatePreview(array $componentsData, float $baseSalary): array
    {
        $preview = [
            'earnings' => [],
            'deductions' => [],
            'gross' => 0,
            'total_deductions' => 0,
            'net' => 0,
        ];

        // First find the Basic component amount
        $basicAmount = $baseSalary;

        // Fetch all components to have metadata (code, type, etc.)
        $componentIds = array_column($componentsData, 'id');
        $componentsMeta = SalaryComponent::whereIn('id', $componentIds)->get()->keyBy('id');

        // Let's run a calculation pass
        foreach ($componentsData as $comp) {
            $meta = $componentsMeta->get($comp['id']);
            if (!$meta) continue;

            $amount = 0;
            if ($meta->code === 'BASIC') {
                $amount = $baseSalary;
            } elseif ($comp['calculation_type'] === 'percentage' || $meta->calculation_type === 'percentage') {
                $pct = floatval($comp['percentage'] ?? $meta->default_amount ?? 0);
                $amount = round(($basicAmount * $pct) / 100, 2);
            } else {
                $amount = floatval($comp['amount'] ?? $meta->default_amount ?? 0);
            }

            $item = [
                'id' => $meta->id,
                'name' => $meta->name,
                'code' => $meta->code,
                'type' => $meta->type,
                'amount' => $amount,
                'percentage' => $comp['percentage'] ?? null,
                'calculation_type' => $comp['calculation_type'] ?? $meta->calculation_type,
            ];

            if ($meta->type === 'earning') {
                $preview['earnings'][] = $item;
                $preview['gross'] += $amount;
            } else {
                $preview['deductions'][] = $item;
                $preview['total_deductions'] += $amount;
            }
        }

        $preview['net'] = $preview['gross'] - $preview['total_deductions'];

        return $preview;
    }

    /**
     * Assign a salary structure to an employee.
     */
    public function assignToEmployee(string $employeeUuid, string $structureUuid, float $baseSalary, string $effectiveFrom, ?string $reason = null): EmployeeSalary
    {
        return DB::transaction(function () use ($employeeUuid, $structureUuid, $baseSalary, $effectiveFrom, $reason) {
            $employee = Employee::where('uuid', $employeeUuid)->firstOrFail();
            $structure = $this->structureRepo->findByUuidOrFail($structureUuid);

            // Deactivate current active salary
            EmployeeSalary::where('employee_id', $employee->id)
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                    'effective_to' => Carbon::parse($effectiveFrom)->subDay()->toDateString()
                ]);

            // Create new EmployeeSalary
            $employeeSalary = EmployeeSalary::create([
                'uuid' => Str::uuid()->toString(),
                'employee_id' => $employee->id,
                'salary_structure_id' => $structure->id,
                'base_salary' => $baseSalary,
                'effective_from' => $effectiveFrom,
                'is_active' => true,
                'revision_reason' => $reason,
            ]);

            // Calculate component values and attach them
            $structureComponents = $structure->components;
            $attachData = [];

            foreach ($structureComponents as $component) {
                $amount = 0;
                if ($component->code === 'BASIC') {
                    $amount = $baseSalary;
                } elseif ($component->pivot->percentage || $component->calculation_type === 'percentage') {
                    $pct = floatval($component->pivot->percentage ?? $component->default_amount);
                    $amount = round(($baseSalary * $pct) / 100, 2);
                } else {
                    $amount = floatval($component->pivot->amount ?? $component->default_amount);
                }

                $attachData[$component->id] = ['amount' => $amount];
            }

            $employeeSalary->components()->attach($attachData);

            return $employeeSalary->fresh(['components', 'salaryStructure']);
        });
    }
}

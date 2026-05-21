<?php

namespace App\Services;

use App\Repositories\HolidayRepository;
use App\Models\Holiday;
use Illuminate\Support\Collection;

class HolidayService
{
    public function __construct(protected HolidayRepository $holidayRepo)
    {}

    public function getForYear(int $year)
    {
        return $this->holidayRepo->getForYear($year);
    }

    public function getAvailableYears(): array
    {
        return $this->holidayRepo->getAvailableYears();
    }

    public function create(array $data): Holiday
    {
        // Map frontend type to database type
        $data['type'] = $this->mapFrontendToDbType($data['type']);
        $data['is_recurring'] = $data['is_recurring'] ?? false;

        return $this->holidayRepo->create($data);
    }

    public function update(string $uuid, array $data): Holiday
    {
        $holiday = $this->holidayRepo->findByUuidOrFail($uuid);
        if (isset($data['type'])) {
            $data['type'] = $this->mapFrontendToDbType($data['type']);
        }
        $data['is_recurring'] = $data['is_recurring'] ?? $holiday->is_recurring;

        $holiday->update($data);
        return $holiday->fresh();
    }

    public function delete(string $uuid): bool
    {
        $holiday = $this->holidayRepo->findByUuidOrFail($uuid);
        return $holiday->delete();
    }

    /**
     * Map type between frontend (national, optional, restricted)
     * and DB schema (public, optional, company)
     */
    protected function mapFrontendToDbType(string $type): string
    {
        return match ($type) {
            'national' => 'public',
            'restricted' => 'company',
            'optional' => 'optional',
            default => $type
        };
    }
}

<?php

namespace App\Repositories;

use App\Models\Holiday;

class HolidayRepository extends BaseRepository
{
    public function __construct(Holiday $model)
    {
        parent::__construct($model);
    }

    /**
     * Get holidays for a specific year.
     */
    public function getForYear(int $year)
    {
        return $this->model->whereYear('date', $year)
            ->orderBy('date', 'asc')
            ->get();
    }

    /**
     * Get unique years in holidays table to build filter list.
     */
    public function getAvailableYears(): array
    {
        $years = $this->model->selectRaw('YEAR(date) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        if (empty($years)) {
            $years = [now()->year];
        }

        return $years;
    }
}

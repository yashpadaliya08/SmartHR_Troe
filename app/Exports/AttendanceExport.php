<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(
        protected array $summary,
        protected int   $month,
        protected int   $year
    ) {}

    public function collection(): Collection
    {
        return collect($this->summary);
    }

    public function headings(): array
    {
        return [
            'Employee Code',
            'Employee Name',
            'Department',
            'Present Days',
            'Absent Days',
            'Late Arrivals',
            'Half Days',
            'On Leave',
            'Total Records',
        ];
    }

    public function map($row): array
    {
        return [
            $row['employee']->employee_code,
            $row['employee']->full_name,
            $row['employee']->department?->name ?? 'N/A',
            $row['present'],
            $row['absent'],
            $row['late'],
            $row['half_day'],
            $row['on_leave'],
            $row['total_days'],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF10B981']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }

    public function title(): string
    {
        return 'Attendance ' . date('F', mktime(0, 0, 0, $this->month, 1)) . ' ' . $this->year;
    }
}

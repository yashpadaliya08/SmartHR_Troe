<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PayrollExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(protected $summary) {}

    public function collection(): Collection
    {
        return collect($this->summary);
    }

    public function headings(): array
    {
        return [
            'Period',
            'Month',
            'Year',
            'Status',
            'Employees',
            'Total Gross (₹)',
            'Total Deductions (₹)',
            'Total Net Pay (₹)',
        ];
    }

    public function map($row): array
    {
        return [
            $row['payroll']->period,
            $row['payroll']->month_name,
            $row['payroll']->year,
            $row['payroll']->status?->label() ?? 'N/A',
            $row['employee_count'],
            number_format($row['total_gross'], 2),
            number_format($row['total_deductions'], 2),
            number_format($row['total_net'], 2),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => 'solid', 'startColor' => ['argb' => 'FFF59E0B']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }

    public function title(): string
    {
        return 'Payroll Summary';
    }
}

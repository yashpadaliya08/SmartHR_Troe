<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmployeeExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(protected $employees) {}

    public function collection(): Collection
    {
        return collect($this->employees);
    }

    public function headings(): array
    {
        return [
            'Employee Code',
            'First Name',
            'Last Name',
            'Email',
            'Phone',
            'Department',
            'Designation',
            'Employment Type',
            'Employment Status',
            'Joining Date',
            'Gender',
            'Date of Birth',
            'Nationality',
        ];
    }

    public function map($employee): array
    {
        return [
            $employee->employee_code,
            $employee->first_name,
            $employee->last_name,
            $employee->email,
            $employee->phone ?? 'N/A',
            $employee->department?->name ?? 'N/A',
            $employee->designation?->name ?? 'N/A',
            $employee->employment_type?->label() ?? 'N/A',
            $employee->employment_status?->label() ?? 'N/A',
            $employee->joining_date?->format('d M Y') ?? 'N/A',
            $employee->gender?->label() ?? 'N/A',
            $employee->date_of_birth?->format('d M Y') ?? 'N/A',
            $employee->nationality ?? 'N/A',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF4F46E5']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }

    public function title(): string
    {
        return 'Employee Directory';
    }
}

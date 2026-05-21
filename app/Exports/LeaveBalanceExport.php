<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LeaveBalanceExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(protected $employees) {}

    public function collection(): Collection
    {
        return collect($this->employees)->flatMap(function ($employee) {
            if ($employee->leaveBalances->isEmpty()) {
                return [['employee' => $employee, 'balance' => null, 'leave_type_name' => 'No Balances']];
            }
            return $employee->leaveBalances->map(fn($b) => [
                'employee'        => $employee,
                'balance'         => $b,
                'leave_type_name' => $b->leaveType?->name ?? 'N/A',
            ]);
        });
    }

    public function headings(): array
    {
        return [
            'Employee Code',
            'Employee Name',
            'Department',
            'Leave Type',
            'Entitled Days',
            'Used Days',
            'Remaining Days',
            'Carry Forward',
        ];
    }

    public function map($row): array
    {
        $emp     = $row['employee'];
        $balance = $row['balance'];

        return [
            $emp->employee_code,
            $emp->full_name,
            $emp->department?->name ?? 'N/A',
            $row['leave_type_name'],
            $balance?->entitled ?? 0,
            $balance?->taken ?? 0,
            $balance?->balance ?? 0,
            $balance?->carry_forward ?? 0,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => 'solid', 'startColor' => ['argb' => 'FFEF4444']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }

    public function title(): string
    {
        return 'Leave Balances';
    }
}

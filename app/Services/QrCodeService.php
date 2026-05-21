<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    /**
     * Generate QR code for an employee and save as PNG.
     */
    public function generateForEmployee(Employee $employee): string
    {
        $directory = 'qrcodes';
        Storage::disk('public')->makeDirectory($directory);

        $fileName = $directory . '/' . $employee->employee_code . '.svg';

        $qrContent = QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->margin(1)
            ->generate($employee->qr_code_data);

        Storage::disk('public')->put($fileName, $qrContent);

        return $fileName;
    }

    /**
     * Validate QR code data and return the employee.
     */
    public function validateQrData(string $qrData): ?Employee
    {
        return Employee::where('qr_code_data', $qrData)
            ->where('employment_status', 'active')
            ->first();
    }

    /**
     * Regenerate QR code for an employee.
     */
    public function regenerate(Employee $employee): string
    {
        // Delete old QR if exists
        if ($employee->qr_code_path) {
            Storage::disk('public')->delete($employee->qr_code_path);
        }

        return $this->generateForEmployee($employee);
    }
}

<?php

namespace App\Enums;

enum AttendanceSource: string
{
    case QR_SCAN = 'qr_scan';
    case MANUAL = 'manual';
    case SYSTEM = 'system';
    case BIOMETRIC = 'biometric';

    public function label(): string
    {
        return match ($this) {
            self::QR_SCAN => 'QR Scan',
            self::MANUAL => 'Manual',
            self::SYSTEM => 'System',
            self::BIOMETRIC => 'Biometric',
        };
    }
}

<?php

namespace App\Enums;

enum EmploymentStatus: string
{
    case ACTIVE = 'active';
    case ON_LEAVE = 'on_leave';
    case PROBATION = 'probation';
    case TERMINATED = 'terminated';
    case RESIGNED = 'resigned';
    case RETIRED = 'retired';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Active',
            self::ON_LEAVE => 'On Leave',
            self::PROBATION => 'Probation',
            self::TERMINATED => 'Terminated',
            self::RESIGNED => 'Resigned',
            self::RETIRED => 'Retired',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ACTIVE => 'success',
            self::ON_LEAVE => 'warning',
            self::PROBATION => 'info',
            self::TERMINATED => 'danger',
            self::RESIGNED => 'secondary',
            self::RETIRED => 'dark',
        };
    }
}

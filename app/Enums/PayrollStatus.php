<?php

namespace App\Enums;

enum PayrollStatus: string
{
    case DRAFT = 'draft';
    case PROCESSING = 'processing';
    case COMPUTED = 'computed';
    case REVIEWED = 'reviewed';
    case LOCKED = 'locked';
    case DISBURSED = 'disbursed';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::PROCESSING => 'Processing',
            self::COMPUTED => 'Computed',
            self::REVIEWED => 'Reviewed',
            self::LOCKED => 'Locked',
            self::DISBURSED => 'Disbursed',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'secondary',
            self::PROCESSING => 'info',
            self::COMPUTED => 'primary',
            self::REVIEWED => 'warning',
            self::LOCKED => 'dark',
            self::DISBURSED => 'success',
        };
    }
}

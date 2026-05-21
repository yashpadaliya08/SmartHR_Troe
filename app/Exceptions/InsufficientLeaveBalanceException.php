<?php

namespace App\Exceptions;

class InsufficientLeaveBalanceException extends BusinessLogicException
{
    public function __construct(string $message = 'Insufficient leave balance')
    {
        parent::__construct($message, 422);
    }
}

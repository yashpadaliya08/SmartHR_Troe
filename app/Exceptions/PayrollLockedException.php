<?php

namespace App\Exceptions;

class PayrollLockedException extends BusinessLogicException
{
    public function __construct(string $message = 'Payroll is locked and cannot be modified')
    {
        parent::__construct($message, 423);
    }
}

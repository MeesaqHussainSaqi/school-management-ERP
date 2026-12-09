<?php

namespace App\Exceptions\Fee;

use Exception;

class FeeInvoiceAlreadyExistsException extends Exception
{
    public function __construct(int $enrollmentId, string $billingMonth)
    {
        parent::__construct(
            "An invoice already exists for enrollment #{$enrollmentId} for billing month {$billingMonth}."
        );
    }
}
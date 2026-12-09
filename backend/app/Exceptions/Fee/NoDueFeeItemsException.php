<?php

namespace App\Exceptions\Fee;

use Exception;

class NoDueFeeItemsException extends Exception
{
    public function __construct(int $enrollmentId, string $billingMonth)
    {
        parent::__construct(
            "No fee items are due for enrollment #{$enrollmentId} in {$billingMonth} " .
            "(monthly items already resolved, or non-monthly items don't start this month / are already invoiced)."
        );
    }
}
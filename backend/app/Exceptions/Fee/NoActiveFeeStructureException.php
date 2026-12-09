<?php

namespace App\Exceptions\Fee;

use Exception;

class NoActiveFeeStructureException extends Exception
{
    public function __construct(int $classId, string $academicYear)
    {
        parent::__construct(
            "No active fee structure found for class #{$classId}, academic year {$academicYear}."
        );
    }
}
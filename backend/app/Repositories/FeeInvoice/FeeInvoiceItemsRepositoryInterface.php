<?php

namespace App\Repositories\FeeInvoice;

use App\Models\FeeInvoice;
use App\Models\FeeStructure;
use App\Models\StudentEnrollment;
use Illuminate\Support\Collection;

interface FeeInvoiceItemsRepositoryInterface
{
    public function getEnrollmentWithContext(int $enrollmentId): ?StudentEnrollment;

    // public function getActiveEnrollmentIds(int $campusId, int $classId=-1): Collection;

    public function invoiceExistsForMonth(int $enrollmentId, string $billingMonth): bool;

    public function getActiveFeeStructure(int $schoolId, int $campusId, int $classId, string $academicYear): ?FeeStructure;

    public function getDueStructureItems(int $feeStructureId, string $billingMonth): Collection;

    public function oneTimeItemAlreadyInvoiced(int $enrollmentId, int $feeStructureItemId): bool;

    public function getActiveConcessions(int $enrollmentId, string $academicYear): Collection;

    public function getCurrentLedgerBalance(int $enrollmentId): float;

    public function getAvailableAdvancePayments(int $enrollmentId): Collection;

    public function updatePaymentAdvanceBalance(int $paymentId, float $newBalance): void;

    public function createLedgerEntry(array $data): \App\Models\StudentAdvanceLedger;

    public function generateInvoiceNumber(int $schoolId): string;

    public function createInvoice(array $data): FeeInvoice;

    public function createInvoiceItems(int $invoiceId, array $items): void;

    public function getByCampusId(int $campusId, ?string $search = null, ?string $status = null);

    public function getById(int $id): ?FeeInvoice;
}
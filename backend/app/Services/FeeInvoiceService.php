<?php

namespace App\Services;

use App\Exceptions\Fee\FeeInvoiceAlreadyExistsException;
use App\Exceptions\Fee\NoActiveFeeStructureException;
use App\Exceptions\Fee\NoDueFeeItemsException;
use App\Models\FeeInvoice;
use App\Models\FeeStructureItem;
use App\Repositories\FeeInvoice\FeeInvoiceItemsRepositoryInterface;
use App\Repositories\FeeInvoice\FeeInvoiceRepositoryInterface;
use App\Repositories\FeeStructure\FeeStructureRepositoryInterface;
use App\Repositories\FeeStructureItems\FeeStructureItemsRepositoryInterface;
use App\Repositories\Student\StudentEnrollmentRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Configurations\Constant;

class FeeInvoiceService
{
    public function __construct(
        protected FeeInvoiceRepositoryInterface $repository, 
        protected StudentEnrollmentRepositoryInterface $studentEnrollmentRepository, 
        protected FeeStructureRepositoryInterface $feeStructureRepository, 
        protected FeeStructureItemsRepositoryInterface $feeStructureItemsRepository,
        protected FeeInvoiceItemsRepositoryInterface $feeInvoiceItemsRepository,
        ) {}

    public function getByCampusId(array $data)
    {
        $result =$this->repository->getByCampusId($data);
        return $result;
        
    }

    public function getById(int $id): ?FeeInvoice
    {
        return $this->repository->getById($id);
    }

    /**
     * Single on-demand invoice. Owns its own transaction.
     */
    public function generateSingle(int $enrollmentId, string $billingMonth, ?int $generatedBy = null): FeeInvoice
    {
        return DB::transaction(function () use ($enrollmentId, $billingMonth, $generatedBy) {
            return $this->generateInvoiceForEnrollment($enrollmentId, $billingMonth, $generatedBy);
        });
    }

    /**
     * Bulk generation for a campus+class. Batch-fetches enrollment ids upfront
     * (no N+1), then wraps EACH invoice in its own transaction so one bad
     * enrollment doesn't roll back the whole batch. Returns a per-enrollment
     * summary rather than throwing, so callers get a full picture of what
     * happened across the batch.
     */
    public function generateBulk(array $data): array
    {
        $campusId = $data['campus_id'] ?? null;
        $classId = $data['class_id'] ?? null;
        $scope = $data['scope'] ?? 'whole_campus';
        $billingMonth = $data['billing_month'] ?? null;
        $generatedBy = $data['generated_by'] ?? null;

        $enrollmentIds = match (true) {
            $scope === 'whole_campus' => $this->studentEnrollmentRepository->getActiveEnrollmentIds($campusId),
            $scope === 'per_class' && $classId !== null => $this->studentEnrollmentRepository->getActiveEnrollmentIds($campusId, $classId),
            default => throw new \InvalidArgumentException("Invalid scope or missing class_id for bulk invoice generation."),
        };

        $generated = [];
        $skipped = [];
        $failed = [];

        foreach ($enrollmentIds as $enrollmentId) {
            try {
                $invoice = DB::transaction(
                    fn () => $this->generateInvoiceForEnrollment($enrollmentId, $billingMonth, $generatedBy)
                );

                $generated[] = [
                    'enrollment_id' => $enrollmentId,
                    'invoice_id' => $invoice->id,
                    'invoice_number' => $invoice->invoice_number,
                ];
            } catch (FeeInvoiceAlreadyExistsException|NoDueFeeItemsException|NoActiveFeeStructureException $e) {
                $skipped[] = ['enrollment_id' => $enrollmentId, 'reason' => $e->getMessage()];
            } catch (\Throwable $e) {
                report($e); // log the unexpected ones — you don't want these silently swallowed
                $failed[] = ['enrollment_id' => $enrollmentId, 'reason' => $e->getMessage()];
            }
        }

        return $this->buildBulkResult($billingMonth, $enrollmentIds->count(), $generated, $skipped, $failed);
    }
    private function buildBulkResult(?string $billingMonth,int $total,array $generated,array $skipped,array $failed): array 
    {
        $hasIssues = !empty($skipped) || !empty($failed);
        $status = $hasIssues
        ? (empty($generated) ? 'failed' : 'partial')
        : 'success';
        $code = match ($status) {
            'success' => Constant::SUCCESS_CODE,
            'partial' => Constant::PARTIAL_SUCCESS_CODE,
            'failed'  => Constant::FAILED_CODE,
        };
        $result = [
            'status' => $status,
            'code' => $code,
            'billing_month' => $billingMonth,
            'total_enrollments' => $total,
            'generated_count' => count($generated),
            'skipped_count' => count($skipped),
            'failed_count' => count($failed),
        ];

        if (!$hasIssues) {
            $result['message'] = "Successfully generated {$result['generated_count']} invoices.";
            return $result;
        }

        $result['message'] = "Bulk generation completed with issues.";
        $result['report'] = [
            'generated' => $generated,
            'skipped' => $skipped,
            'failed' => $failed,
        ];

        return $result;
    }

    /**
     * SINGLE SOURCE OF TRUTH for building an invoice:
     * resolve fee_structure -> pull due fee_structure_items -> prorate ->
     * apply concessions -> write fee_invoice + fee_invoice_items -> apply
     * advance balance. Called by generateSingle() and generateBulk() only.
     * Must run inside a transaction (callers own that).
     */
    protected function generateInvoiceForEnrollment(int $enrollmentId, string $billingMonth, ?int $generatedBy = null): FeeInvoice
    {
        $enrollment = $this->studentEnrollmentRepository->GetById($enrollmentId);
        if (!$enrollment) {
            throw new \InvalidArgumentException("Student enrollment #{$enrollmentId} not found.");
        }

        if ($this->repository->invoiceExistsForMonth($enrollmentId, $billingMonth)) {
            throw new FeeInvoiceAlreadyExistsException($enrollmentId, $billingMonth);
        }
        
        $data = [
            'school_id' => $enrollment->school_id,
            'campus_id' => $enrollment->campus_id,
            'class_id' => $enrollment->class_id,
            'academic_year' => $enrollment->academic_year,
        ];

        $feeStructure = $this->feeStructureRepository->getActiveFeeStructure($data);
        //log fee Srructure
        if (!$feeStructure) {
            throw new NoActiveFeeStructureException($enrollment->class_id, $enrollment->academic_year);
        }

        $structureItems = $this->feeStructureItemsRepository->getDueStructureItems($feeStructure->id, $billingMonth);

        // Drop one-time items that were already billed in a prior invoice.
        $structureItems = $structureItems->reject(function (FeeStructureItem $item) use ($enrollmentId) {
            return $item->billing_cycle === 'One Time'
                && $this->repository->oneTimeItemAlreadyInvoiced($enrollmentId, $item->id);
        })->values();

        if ($structureItems->isEmpty()) {
            throw new NoDueFeeItemsException($enrollmentId, $billingMonth);
        }

        $concessions = $this->repository->getActiveConcessions($enrollmentId, $enrollment->academic_year);
        $billingMonthDate = Carbon::createFromFormat('Y-m', $billingMonth)->startOfMonth();

        [$lineItems, $subtotal, $totalItemDiscount] = $this->buildLineItems($structureItems, $enrollment, $concessions, $billingMonthDate);

        $totalAmount = round($subtotal - $totalItemDiscount, 2);
        $dueDate = $this->calculateDueDate($structureItems, $billingMonthDate);

        $advanceBalance = $this->repository->getCurrentLedgerBalance($enrollmentId);
        $advanceApplied = round(min($advanceBalance, $totalAmount), 2);
        $paidAmount = $advanceApplied;
        $balanceAmount = round($totalAmount - $paidAmount, 2);

        $status = match (true) {
            $totalAmount <= 0 => 'paid',
            $balanceAmount <= 0 => 'paid',
            $paidAmount > 0 => 'partial',
            default => 'sent',
        };

        $invoice = $this->repository->createInvoice([
            'school_id' => $enrollment->school_id,
            'campus_id' => $enrollment->campus_id,
            'student_enrollment_id' => $enrollmentId,
            'invoice_number' => $this->repository->generateInvoiceNumber($enrollment->school_id),
            'invoice_date' => now()->toDateString(),
            'billing_month' => $billingMonth,
            'due_date' => $dueDate,
            'subtotal' => round($subtotal, 2),
            'total_item_discount' => round($totalItemDiscount, 2),
            'manual_discount_amount' => 0,
            'late_fee' => 0,
            'adjustment_amount' => 0,
            'total_amount' => $totalAmount,
            'advance_applied' => $advanceApplied,
            'paid_amount' => $paidAmount,
            'balance_amount' => $balanceAmount,
            'status' => $status,
            'generated_by' => $generatedBy,
        ]);

        $this->feeInvoiceItemsRepository->createInvoiceItems($invoice->id, $lineItems);

        if ($advanceApplied > 0) {
            $this->applyAdvanceToInvoice($enrollment, $invoice, $advanceApplied);
        }

        return $invoice->fresh('items');
    }

    /**
     * @return array{0: array<int, array<string, mixed>>, 1: float, 2: float}
     */
    protected function buildLineItems(Collection $structureItems, $enrollment, Collection $concessions, Carbon $billingMonthDate): array
    {
        $lineItems = [];
        $subtotal = 0.0;
        $totalItemDiscount = 0.0;
        $displayOrder = 0;

        foreach ($structureItems as $item) {
            $prorationFactor = $this->calculateProrationFactor($item, $enrollment, $billingMonthDate);
            $originalAmount = (float) $item->amount;
            $proratedAmount = round($originalAmount * $prorationFactor, 2);

            [$discountAmount, $concessionId] = $this->calculateConcessionDiscount($item, $proratedAmount, $concessions);

            $netAmount = round($proratedAmount - $discountAmount, 2);

            $subtotal += $proratedAmount;
            $totalItemDiscount += $discountAmount;

            $lineItems[] = [
                'fee_structure_item_id' => $item->id,
                'fee_type_id' => $item->fee_type_id,
                'fee_concession_id' => $concessionId,
                'installment_number' => 1,
                'description' => optional($item->feeType)->name ?? 'Fee',
                'original_amount' => $originalAmount,
                'proration_factor' => $prorationFactor,
                'prorated_amount' => $proratedAmount,
                'discount_amount' => $discountAmount,
                'late_fee_amount' => 0,
                'net_amount' => $netAmount,
                'paid_amount' => 0,
                'balance_amount' => $netAmount,
                'status' => 'pending',
                'display_order' => $displayOrder++,
            ];
        }

        return [$lineItems, $subtotal, $totalItemDiscount];
    }

    /**
     * Simplified proration model - flag for review:
     * - 'none' / 'full_month'  -> always full amount
     * - 'half_month'           -> full if enrolled on/before the 15th, half otherwise
     * - 'daily' / 'weekly'     -> fraction of the period remaining from enrollment date
     * Only applies when the enrollment date falls inside the item's period;
     * enrollments predating the period always get the full amount.
     */
    protected function calculateProrationFactor(FeeStructureItem $item, $enrollment, Carbon $billingMonthDate): float
    {
        if (in_array($item->proration_rule, ['none', 'full_month'], true)) {
            return 1.0;
        }

        $enrollmentDate = $enrollment->enrollment_date
            ? Carbon::parse($enrollment->enrollment_date)
            : Carbon::parse($enrollment->admission_date ?? now());

        $periodStart = $item->billing_cycle === 'Monthly'
            ? $billingMonthDate->copy()->startOfMonth()
            : Carbon::parse($item->billing_period_start ?? $billingMonthDate);
        $periodEnd = $item->billing_cycle === 'Monthly'
            ? $billingMonthDate->copy()->endOfMonth()
            : Carbon::parse($item->billing_period_end ?? $billingMonthDate->copy()->endOfMonth());

        if ($enrollmentDate->lte($periodStart)) {
            return 1.0;
        }

        if ($enrollmentDate->gt($periodEnd)) {
            return 0.0;
        }

        return match ($item->proration_rule) {
            'half_month' => $enrollmentDate->day <= 15 ? 1.0 : 0.5,
            'daily', 'weekly' => round(
                ($periodEnd->diffInDays($enrollmentDate) + 1) / max($periodStart->diffInDays($periodEnd) + 1, 1),
                4
            ),
            default => 1.0,
        };
    }

    /**
     * First matching approved concession wins (applicable_fee_type_ids null = applies
     * to all fee types). If you need stacking/priority across multiple concessions,
     * this is the one place to extend.
     */
    protected function calculateConcessionDiscount(FeeStructureItem $item, float $proratedAmount, Collection $concessions): array
    {
        $matched = $concessions->first(function ($concession) use ($item) {
            return $concession->feeDiscount !== null
                && $concession->feeDiscount->appliesToFeeType((int) $item->fee_type_id);
        });

        if (!$matched) {
            return [0.0, null];
        }

        $discount = $matched->feeDiscount;

        return [$discount->calculateDiscountAmount($proratedAmount), $matched->id];
    }

    protected function calculateDueDate(Collection $structureItems, Carbon $billingMonthDate): string
    {
        $dueDay = $structureItems->min('due_day') ?? 10;

        return $billingMonthDate->copy()->startOfMonth()->addDays(max($dueDay - 1, 0))->toDateString();
    }

    /**
     * FIFO consumption of available advance payments, updating both
     * fee_payments.advance_balance (snapshot) and student_advance_ledger
     * (authoritative running balance) so the two stay in sync per the
     * locked design decision.
     */
    protected function applyAdvanceToInvoice($enrollment, FeeInvoice $invoice, float $advanceApplied): void
    {
        $remaining = $advanceApplied;
        $advancePayments = $this->repository->getAvailableAdvancePayments($enrollment->id);
        $ledgerBalance = $this->repository->getCurrentLedgerBalance($enrollment->id);

        foreach ($advancePayments as $payment) {
            if ($remaining <= 0) {
                break;
            }

            $consume = round(min($remaining, (float) $payment->advance_balance), 2);
            if ($consume <= 0) {
                continue;
            }

            $this->repository->updatePaymentAdvanceBalance(
                $payment->id,
                round((float) $payment->advance_balance - $consume, 2)
            );

            $ledgerBalance = round($ledgerBalance - $consume, 2);

            $this->repository->createLedgerEntry([
                'student_enrollment_id' => $enrollment->id,
                'fee_payment_id' => $payment->id,
                'fee_invoice_id' => $invoice->id,
                'transaction_type' => 'debit',
                'amount' => $consume,
                'balance_after' => $ledgerBalance,
                'description' => "Advance applied to invoice #{$invoice->invoice_number}",
                'transaction_date' => now()->toDateString(),
            ]);

            $remaining = round($remaining - $consume, 2);
        }
    }
}

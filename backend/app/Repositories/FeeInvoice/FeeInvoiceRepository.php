<?php

namespace App\Repositories\FeeInvoice;

use App\Models\FeeInvoice;
use App\Models\FeeInvoiceItem;
use App\Models\FeeStructure;
use App\Models\FeeStructureItem;
use App\Models\FeeConcession;
use App\Models\FeePayment;
use App\Models\StudentAdvanceLedger;
use App\Models\StudentEnrollment;
use App\Repositories\BaseRepository;
use App\Repositories\FeeInvoice\FeeInvoiceRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

/**
 * NOTE: This does not extend a BaseRepository because its interface wasn't
 * provided. If you have a BaseRepository with findById()/create()/baseWith()
 * conventions, wire this to extend it - the method bodies below are already
 * split into single-purpose queries so that should be a mechanical change.
 *
 * NOTE: Assumes `student_enrollments` has: school_id, campus_id, class_id,
 * academic_year, enrollment_date (or admission_date), status. Adjust field
 * names in getEnrollmentWithContext() / callers if yours differ.
 */

class FeeInvoiceRepository extends BaseRepository implements FeeInvoiceRepositoryInterface
{
    public function __construct(FeeInvoice $feeStructure)
    {
        $this->model = $feeStructure;
        $this->modelName = class_basename($this->model);
    }
    // public function getEnrollmentWithContext(int $enrollmentId): ?StudentEnrollment
    // {
    //     return StudentEnrollment::query()->find($enrollmentId);
    // }

    public function getActiveEnrollmentIds(int $campusId, int $classId=-1): Collection
    {
        if($classId === -1) {
            return StudentEnrollment::query()
                ->where('campus_id', $campusId)
                ->where('status', 'active')
                ->pluck('id');
        }
        return StudentEnrollment::query()
            ->where('campus_id', $campusId)
            ->where('class_id', $classId)
            ->where('status', 'active')
            ->pluck('id');
    }

    public function invoiceExistsForMonth(int $enrollmentId, string $billingMonth): bool
    {
        return FeeInvoice::query()
            ->where('student_enrollment_id', $enrollmentId)
            ->where('billing_month', $billingMonth)
            ->whereNotIn('status', ['cancelled', 'void'])
            ->exists();
    }

    // public function getActiveFeeStructure(int $schoolId, int $campusId, int $classId, string $academicYear): ?FeeStructure
    // {
    //     return FeeStructure::query()
    //         ->where('school_id', $schoolId)
    //         ->where('campus_id', $campusId)
    //         ->where('class_id', $classId)
    //         ->where('academic_year', $academicYear)
    //         ->where('status', 'active')
    //         ->whereDate('effective_from', '<=', now())
    //         ->whereDate('effective_to', '>=', now())
    //         ->first();
    // }

    /**
     * Items "due" for a billing month:
     * - Monthly cycle items are always due (recurring by definition).
     * - Non-monthly cycle items (Quarterly/Semi Annually/Annually/One Time) are due
     *   only in the month their billing_period_start falls in - they are billed
     *   once per period, not every month within it.
     */
    // public function getDueStructureItems(int $feeStructureId, string $billingMonth): Collection
    // {
    //     $billingMonthDate = Carbon::createFromFormat('Y-m', $billingMonth)->startOfMonth();

    //     return FeeStructureItem::query()
    //         ->where('fee_structure_id', $feeStructureId)
    //         ->where('status', 'active')
    //         ->get()
    //         ->filter(function (FeeStructureItem $item) use ($billingMonthDate) {
    //             if ($item->billing_cycle === 'Monthly') {
    //                 return true;
    //             }

    //             if (!$item->billing_period_start) {
    //                 return false;
    //             }

    //             return Carbon::parse($item->billing_period_start)->isSameMonth($billingMonthDate);
    //         })
    //         ->values();
    // }

    public function oneTimeItemAlreadyInvoiced(int $enrollmentId, int $feeStructureItemId): bool
    {
        return FeeInvoiceItem::query()
            ->where('fee_structure_item_id', $feeStructureItemId)
            ->whereHas('invoice', function ($q) use ($enrollmentId) {
                $q->where('student_enrollment_id', $enrollmentId)
                  ->whereNotIn('status', ['cancelled', 'void']);
            })
            ->exists();
    }

    public function getActiveConcessions(int $enrollmentId, string $academicYear): Collection
    {
        return FeeConcession::with('feeDiscount')
            ->where('student_enrollment_id', $enrollmentId)
            ->where('academic_year', $academicYear)
            ->where('status', 'approved')
            ->whereDate('valid_from', '<=', now())
            ->whereDate('valid_to', '>=', now())
            ->get();
    }

    /**
     * Authoritative current advance balance = latest ledger entry's balance_after.
     * Kept in sync with fee_payments.advance_balance by the service layer on write.
     */
    public function getCurrentLedgerBalance(int $enrollmentId): float
    {
        $latest = StudentAdvanceLedger::query()
            ->where('student_enrollment_id', $enrollmentId)
            ->orderByDesc('id')
            ->value('balance_after');

        return (float) ($latest ?? 0);
    }

    public function getAvailableAdvancePayments(int $enrollmentId): Collection
    {
        return FeePayment::query()
            ->where('student_enrollment_id', $enrollmentId)
            ->where('is_advance', true)
            ->where('advance_balance', '>', 0)
            ->where('status', 'completed')
            ->orderBy('payment_date')
            ->orderBy('id')
            ->get();
    }

    public function updatePaymentAdvanceBalance(int $paymentId, float $newBalance): void
    {
        FeePayment::query()->whereKey($paymentId)->update(['advance_balance' => $newBalance]);
    }

    public function createLedgerEntry(array $data): StudentAdvanceLedger
    {
        return StudentAdvanceLedger::create($data);
    }

    /**
     * Row-locked, per-school sequential invoice number. Safe under concurrency
     * because it's called from within the invoice's own DB transaction, so the
     * lock is held until that transaction commits/rolls back.
     */
    public function generateInvoiceNumber(int $schoolId): string
    {
        $prefix = 'INV-' . now()->format('Y') . '-' . $schoolId . '-';

        $last = FeeInvoice::query()
            ->where('school_id', $schoolId)
            ->where('invoice_number', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('id')
            ->value('invoice_number');

        $nextSeq = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad((string) $nextSeq, 6, '0', STR_PAD_LEFT);
    }

    public function createInvoice(array $data): FeeInvoice
    {
        return FeeInvoice::create($data);
    }

    // public function createInvoiceItems(int $invoiceId, array $items): void
    // {
    //     $now = now();
    //     $rows = array_map(function (array $item) use ($invoiceId, $now) {
    //         return array_merge($item, [
    //             'fee_invoice_id' => $invoiceId,
    //             'created_at' => $now,
    //             'updated_at' => $now,
    //         ]);
    //     }, $items);

    //     FeeInvoiceItem::insert($rows);
    // }

    public function getByCampusId(array $data)
    {
        $campusId = $data['campus_id'] ?? null;
        $status = $data['filters']['status'] ?? null;
        $classId = $data['filters']['class_id'] ?? null;
        $billingMonth = $data['filters']['billing_month'] ?? null;

        $relations = $data['relations'] ?? [];
        // Log::info('FeeInvoiceRepository getByCampusId filters: ' . json_encode($data['filters']));
        $this->searchableColumns = ['invoice_number'];
        $this->searchableRelations = [
            'studentEnrollment.studentProfile' => ['first_name', 'last_name'],
        ];

        parent::SetPaginationDetails($data);
        $this->query = $this->model->newQuery();
        // Filter by campus_id
        $this->query->where('campus_id', $campusId);
        if (!empty($classId)) {
            $this->query->whereHas('studentEnrollment', fn($q) => $q->where('class_id', $classId));
        }
        if (!empty($data['relations'])) {
            $this->query->with($relations);
        }
        if (!empty($status)) {
            $this->query->where('status', $status);
        }
        if (!empty($billingMonth)) {
            $this->query->where('billing_month', $billingMonth);
        }

        $this->applySearch($this->search);

        return parent::GetAll($data);
        // return FeeInvoice::query()
        //     ->where('campus_id', $campusId)
        //     ->when($status, fn ($q) => $q->where('status', $status))
        //     ->when($search, fn ($q) => $q->where('invoice_number', 'like', "%{$search}%"))
        //     ->withCount('items')
        //     ->latest('invoice_date')
        //     ->paginate(20);
    }

    public function getById(int $id)
    {
        return FeeInvoice::with(['items' => function ($q) {
                $q->orderBy('display_order');
            },'studentEnrollment','studentEnrollment.studentProfile','studentEnrollment.schoolClass','studentEnrollment.section'])->find($id);
    }
}
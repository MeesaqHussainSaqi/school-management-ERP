<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class StudentFeeAllocation extends BaseModel
{
    use HasFactory, SoftDeletes, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'student_fee_allocations';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'student_enrollment_id',
        'fee_structure_item_id',
        'fee_discount_id',
        'academic_year',
        'billing_cycle',
        'billing_period_start',
        'billing_period_end',
        'installment_number',
        'original_amount',
        'proration_factor',
        'prorated_amount',
        'discount_amount',
        'late_fee_amount',
        'net_amount',
        'due_date',
        'paid_amount',
        'balance_amount',
        'status',
        'waiver_reason',
        'waiver_approved_by',
        'waiver_date',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'billing_period_start' => 'date',
        'billing_period_end' => 'date',
        'installment_number' => 'integer',
        'original_amount' => 'decimal:2',
        'proration_factor' => 'decimal:4',
        'prorated_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'late_fee_amount' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'due_date' => 'date',
        'paid_amount' => 'decimal:2',
        'balance_amount' => 'decimal:2',
        'waiver_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Status options
     */
    public const STATUSES = [
        'pending',
        'partial',
        'paid',
        'overdue',
        'waived',
        'cancelled'
    ];

    /**
     * Billing cycle options
     */
    public const BILLING_CYCLES = [
        'one_time',
        'monthly',
        'quarterly',
        'semi_annually',
        'annually'
    ];

    /**
     * Get the student enrollment.
     */
    public function studentEnrollment()
    {
        return $this->belongsTo(StudentEnrollment::class);
    }

    /**
     * Get the fee structure item.
     */
    public function feeStructureItem()
    {
        return $this->belongsTo(FeeStructureItem::class);
    }

    /**
     * Get the fee discount applied.
     */
    public function feeDiscount()
    {
        return $this->belongsTo(FeeDiscount::class);
    }

    /**
     * Get the user who approved the waiver.
     */
    public function waiverApprovedBy()
    {
        return $this->belongsTo(User::class, 'waiver_approved_by');
    }

    /**
     * Get the invoice items for this allocation.
     */
    public function invoiceItems()
    {
        return $this->hasMany(FeeInvoiceItem::class);
    }

    /**
     * Get the payment allocations for this fee.
     */
    public function paymentAllocations()
    {
        return $this->hasMany(FeePaymentAllocation::class);
    }

    /**
     * Check if the allocation is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->due_date < now()->toDateString() 
            && in_array($this->status, ['pending', 'partial']);
    }

    /**
     * Calculate late fee based on the fee structure item configuration.
     */
    public function calculateLateFee(): float
    {
        if (!$this->isOverdue() || !$this->feeStructureItem) {
            return 0;
        }

        $item = $this->feeStructureItem;
        $daysLate = now()->diffInDays($this->due_date) - $item->late_fee_grace_days;

        if ($daysLate <= 0) {
            return 0;
        }

        $lateFee = match($item->late_fee_type) {
            'fixed' => (float) $item->late_fee_value,
            'percentage' => $this->net_amount * ($item->late_fee_value / 100),
            'per_day_fixed' => $daysLate * (float) $item->late_fee_value,
            'per_day_percentage' => $daysLate * ($this->net_amount * ($item->late_fee_value / 100)),
            default => 0,
        };

        // Apply max late fee cap if set
        if ($item->max_late_fee && $lateFee > $item->max_late_fee) {
            $lateFee = (float) $item->max_late_fee;
        }

        return $lateFee;
    }
}


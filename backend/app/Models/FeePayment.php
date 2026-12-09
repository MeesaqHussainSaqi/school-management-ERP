<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class FeePayment extends BaseModel
{
    use HasFactory, SoftDeletes, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'fee_payments';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'school_id',
        'campus_id',
        'student_enrollment_id',
        'fee_invoice_id',
        'receipt_number',
        'payment_date',
        'amount_received',
        'is_advance',
        'advance_balance',
        'advance_applied_amount',
        'payment_method',
        'transaction_reference',
        'cheque_number',
        'cheque_date',
        'bank_name',
        'bank_branch',
        'remarks',
        'received_by',
        'status',
        'bounced_at',
        'bounce_reason',
        'bounce_charges',
        'refund_amount',
        'refund_date',
        'refund_reason',
        'refund_mode',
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
        'payment_date' => 'date',
        'amount_received' => 'decimal:2',
        'is_advance' => 'boolean',
        'advance_balance' => 'decimal:2',
        'advance_applied_amount' => 'decimal:2',
        'cheque_date' => 'date',
        'bounced_at' => 'datetime',
        'bounce_charges' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'refund_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Status options
     */
    public const STATUSES = [
        'pending',
        'completed',
        'failed',
        'bounced',
        'refunded',
        'cancelled'
    ];

    /**
     * Payment method options
     */
    public const PAYMENT_METHODS = [
        'cash',
        'cheque',
        'bank_transfer',
        'online',
        'card',
        'upi',
        'wallet',
        'other'
    ];

    /**
     * Refund mode options
     */
    public const REFUND_MODES = [
        'cash',
        'cheque',
        'bank_transfer',
        'adjustment'
    ];

    /**
     * Get the school.
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the campus.
     */
    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    /**
     * Get the student enrollment.
     */
    public function studentEnrollment()
    {
        return $this->belongsTo(StudentEnrollment::class);
    }

    /**
     * Get the invoice.
     */
    public function invoice()
    {
        return $this->belongsTo(FeeInvoice::class, 'fee_invoice_id');
    }

    /**
     * Get the user who received the payment.
     */
    public function receivedBy()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    /**
     * Get the payment allocations.
     */
    public function allocations()
    {
        return $this->hasMany(FeePaymentAllocation::class);
    }

    /**
     * Get the advance ledger entries.
     */
    public function advanceLedgerEntries()
    {
        return $this->hasMany(StudentAdvanceLedger::class);
    }

    /**
     * Generate unique receipt number.
     */
    public static function generateReceiptNumber(int $schoolId): string
    {
        $prefix = 'RCP';
        $year = date('Y');
        $month = date('m');
        
        $lastPayment = static::where('school_id', $schoolId)
            ->whereYear('payment_date', $year)
            ->orderBy('id', 'desc')
            ->first();
        
        $sequence = $lastPayment ? (int) substr($lastPayment->receipt_number, -6) + 1 : 1;
        
        return sprintf('%s-%d%s-%06d', $prefix, $year, $month, $sequence);
    }
}


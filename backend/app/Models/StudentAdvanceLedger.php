<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class StudentAdvanceLedger extends BaseModel
{
    use HasFactory, SoftDeletes, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'student_advance_ledger';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'student_enrollment_id',
        'fee_payment_id',
        'fee_invoice_id',
        'transaction_type',
        'amount',
        'balance_after',
        'description',
        'transaction_date',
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
        'amount' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'transaction_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Transaction type options
     */
    public const TRANSACTION_TYPES = [
        'credit',
        'debit'
    ];

    /**
     * Get the student enrollment.
     */
    public function studentEnrollment()
    {
        return $this->belongsTo(StudentEnrollment::class);
    }

    /**
     * Get the payment.
     */
    public function payment()
    {
        return $this->belongsTo(FeePayment::class, 'fee_payment_id');
    }

    /**
     * Get the invoice.
     */
    public function invoice()
    {
        return $this->belongsTo(FeeInvoice::class, 'fee_invoice_id');
    }

    /**
     * Get current advance balance for a student enrollment.
     */
    public static function getCurrentBalance(int $studentEnrollmentId): float
    {
        $lastEntry = static::where('student_enrollment_id', $studentEnrollmentId)
            ->orderBy('id', 'desc')
            ->first();
        
        return $lastEntry ? (float) $lastEntry->balance_after : 0.00;
    }

    /**
     * Add credit entry (advance payment).
     */
    public static function addCredit(
        int $studentEnrollmentId,
        int $feePaymentId,
        float $amount,
        string $description = 'Advance payment received'
    ): self {
        $currentBalance = self::getCurrentBalance($studentEnrollmentId);
        
        return static::create([
            'student_enrollment_id' => $studentEnrollmentId,
            'fee_payment_id' => $feePaymentId,
            'transaction_type' => 'credit',
            'amount' => $amount,
            'balance_after' => $currentBalance + $amount,
            'description' => $description,
            'transaction_date' => now()->toDateString(),
        ]);
    }

    /**
     * Add debit entry (advance applied to invoice).
     */
    public static function addDebit(
        int $studentEnrollmentId,
        int $feeInvoiceId,
        float $amount,
        string $description = 'Advance applied to invoice'
    ): self {
        $currentBalance = self::getCurrentBalance($studentEnrollmentId);
        
        return static::create([
            'student_enrollment_id' => $studentEnrollmentId,
            'fee_invoice_id' => $feeInvoiceId,
            'transaction_type' => 'debit',
            'amount' => $amount,
            'balance_after' => $currentBalance - $amount,
            'description' => $description,
            'transaction_date' => now()->toDateString(),
        ]);
    }
}


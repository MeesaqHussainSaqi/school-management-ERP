<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class FeeInvoice extends BaseModel
{
    use HasFactory, SoftDeletes, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'fee_invoices';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'school_id',
        'campus_id',
        'student_enrollment_id',
        'invoice_number',
        'invoice_date',
        'due_date',
        'billing_month',

        'subtotal',
        'total_item_discount',
        'manual_discount_amount',
        'manual_discount_reason',
        'manual_discount_approved_by',
        'late_fee',
        'adjustment_amount',
        'adjustment_reason',
        'total_amount',
        'advance_applied',
        'paid_amount',
        'balance_amount',
        'status',
        'notes',
        'generated_by',
        'sent_at',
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
        'invoice_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'total_item_discount' => 'decimal:2',
        'manual_discount_amount' => 'decimal:2',
        'late_fee' => 'decimal:2',
        'adjustment_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'advance_applied' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_amount' => 'decimal:2',
        'sent_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Status options
     */
    public const STATUSES = [
        'draft',
        'sent',
        'partial',
        'paid',
        'overdue',
        'cancelled',
        'void'
    ];

    public static function allowedRelations(): array
    {
        return [
            'items',
            'studentEnrollment',
            'studentEnrollment.studentProfile',
            'studentEnrollment.class',
        ];
    }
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
     * Get the user who approved manual discount.
     */
    public function manualDiscountApprovedBy()
    {
        return $this->belongsTo(User::class, 'manual_discount_approved_by');
    }

    /**
     * Get the user who generated the invoice.
     */
    public function generatedBy()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    /**
     * Get the invoice items.
     */
    public function items()
    {
        return $this->hasMany(FeeInvoiceItem::class)->orderBy('display_order');
    }

    /**
     * Get the payments for this invoice.
     */
    public function payments()
    {
        return $this->hasMany(FeePayment::class);
    }

    /**
     * Get the advance ledger entries for this invoice.
     */
    public function advanceLedgerEntries()
    {
        return $this->hasMany(StudentAdvanceLedger::class);
    }

    /**
     * Recalculate totals from items.
     */
    public function recalculateTotals(): void
    {
        $this->subtotal = $this->items()->sum('original_amount');
        $this->total_item_discount = $this->items()->sum('discount_amount');
        
        $this->total_amount = $this->subtotal 
            - $this->total_item_discount 
            - ($this->manual_discount_amount ?? 0)
            + ($this->late_fee ?? 0)
            + ($this->adjustment_amount ?? 0);
        
        $this->balance_amount = $this->total_amount 
            - ($this->paid_amount ?? 0) 
            - ($this->advance_applied ?? 0);
        
        $this->saveQuietly();
    }

    /**
     * Generate unique invoice number.
     */
    public static function generateInvoiceNumber(int $schoolId): string
    {
        $prefix = 'INV';
        $year = date('Y');
        $month = date('m');
        
        $lastInvoice = static::where('school_id', $schoolId)
            ->whereYear('invoice_date', $year)
            ->orderBy('id', 'desc')
            ->first();
        
        $sequence = $lastInvoice ? (int) substr($lastInvoice->invoice_number, -6) + 1 : 1;
        
        return sprintf('%s-%d%s-%06d', $prefix, $year, $month, $sequence);
    }
}


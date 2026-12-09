<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class FeeInvoiceItem extends BaseModel
{
    use HasFactory, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'fee_invoice_items';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'fee_invoice_id',
        'student_fee_allocation_id',
        'fee_type_id',
        'description',
        'billing_period',
        'original_amount',
        'discount_amount',
        'amount',
        'display_order',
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
        'original_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'amount' => 'decimal:2',
        'display_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the invoice.
     */
    public function invoice()
    {
        return $this->belongsTo(FeeInvoice::class, 'fee_invoice_id');
    }

    /**
     * Get the student fee allocation.
     */
    public function studentFeeAllocation()
    {
        return $this->belongsTo(StudentFeeAllocation::class);
    }

    /**
     * Get the fee type.
     */
    public function feeType()
    {
        return $this->belongsTo(FeeType::class);
    }

    /**
     * Get the payment allocations for this invoice item.
     */
    public function paymentAllocations()
    {
        return $this->hasMany(FeePaymentAllocation::class);
    }

    /**
     * Boot method for model events.
     */
    protected static function booted()
    {
        static::saved(function ($item) {
            if ($item->invoice) {
                $item->invoice->recalculateTotals();
            }
        });

        // static::deleted(function ($item) {
        //     if ($item->invoice) {
        //         $item->invoice->recalculateTotals();
        //     }
        // });
    }
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class FeeDiscount extends BaseModel
{
    use HasFactory, SoftDeletes, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'fee_discounts';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'school_id',
        'campus_id',
        'name',
        'code',
        'discount_type',
        'discount_value',
        'category',
        'applicable_fee_type_ids',
        'max_discount_amount',
        'requires_approval',
        'valid_from',
        'valid_to',
        'description',
        'status',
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
        'discount_value' => 'decimal:2',
        'applicable_fee_type_ids' => 'array',
        'max_discount_amount' => 'decimal:2',
        'requires_approval' => 'boolean',
        'valid_from' => 'date',
        'valid_to' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Discount type options
     */
    public const DISCOUNT_TYPES = [
        'percentage',
        'fixed_amount',
        'full_waiver'
    ];

    /**
     * Category options
     */
    public const CATEGORIES = [
        'scholarship',
        'sibling',
        'staff_ward',
        'merit',
        'need_based',
        'early_bird',
        'other'
    ];

    /**
     * Get the school that owns the discount.
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    /**
     * The campus this discount is limited to. A null campus_id makes it
     * available to every campus in the school.
     */
    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    /**
     * Get student fee allocations using this discount.
     */
    public function studentFeeAllocations()
    {
        return $this->hasMany(StudentFeeAllocation::class);
    }

    /**
     * Get fee concessions using this discount.
     */
    public function feeConcessions()
    {
        return $this->hasMany(FeeConcession::class);
    }

    /**
     * Check if discount is currently valid.
     */
    public function isValid(): bool
    {
        $now = now()->toDateString();
        
        if ($this->status !== 'active') {
            return false;
        }

        if ($this->valid_from && $now < $this->valid_from) {
            return false;
        }

        if ($this->valid_to && $now > $this->valid_to) {
            return false;
        }

        return true;
    }

    /**
     * Whether this discount can be used against a fee type. A null list means
     * that the discount applies to every fee type.
     */
    public function appliesToFeeType(int $feeTypeId): bool
    {
        return empty($this->applicable_fee_type_ids)
            || in_array($feeTypeId, $this->applicable_fee_type_ids, true);
    }

    /**
     * Calculate discount amount for a given fee amount.
     */
    public function calculateDiscountAmount(float $feeAmount): float
    {
        $feeAmount = max(0, $feeAmount);

        $discount = match($this->discount_type) {
            'percentage' => $feeAmount * ($this->discount_value / 100),
            'fixed_amount' => min((float) $this->discount_value, $feeAmount),
            'full_waiver' => $feeAmount,
            default => 0,
        };

        // Apply max discount cap if set
        if ($this->max_discount_amount !== null && $discount > (float) $this->max_discount_amount) {
            $discount = (float) $this->max_discount_amount;
        }

        return round(min($discount, $feeAmount), 2);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class FeeStructureItem extends BaseModel
{
    use HasFactory, SoftDeletes, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'fee_structure_items';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'fee_structure_id',
        'fee_type_id',
        'late_fee_rule_id',
        'amount',
        'annual_amount',
        'billing_cycle',
        'due_day',
        'due_months',
        'late_fee_grace_days',
        'proration_rule',
        'min_payment_percentage',
        'prorate',
        'display_order',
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
        'amount' => 'decimal:2',
        'annual_amount' => 'decimal:2',
        'due_day' => 'integer',

        'late_fee_grace_days' => 'integer',
        'min_payment_percentage' => 'decimal:2',
        'prorate' => 'boolean',
        'display_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Billing cycle options
     */
    public const BILLING_CYCLES = [
        'One Time',
        'Monthly',
        'Quarterly',
        'Semi Annually',
        'Annually'
    ];

    /**
     * Late fee type options
     */
    // public const LATE_FEE_TYPES = [
    //     'none',
    //     'fixed',
    //     'percentage',
    //     'per_day_fixed',
    //     'per_day_percentage'
    // ];

    /**
     * Proration rule options
     */
    public const PRORATION_RULES = [
        'none',
        'Daily',
        'Weekly',
        'Half_Month',
        'Full_Month'
    ];

    /**
     * Get the fee structure that owns the item.
     */
    public function feeStructure()
    {
        return $this->belongsTo(FeeStructure::class);
    }

    /**
     * Get the fee type for this item.
     */
    public function feeType()
    {
        return $this->belongsTo(FeeType::class);
    }
    public function lateFeeRule()
    {
        return $this->hasOne(LateFeeRule::class);
    }
    /**
     * Get student allocations for this item.
     */
    public function studentAllocations()
    {
        return $this->hasMany(StudentFeeAllocation::class);
    }

    /**
     * Calculate annual amount based on billing cycle.
     */
    public function calculateAnnualAmount(): float
    {
        return match($this->billing_cycle) {
            'one_time' => (float) $this->amount,
            'monthly' => (float) $this->amount * 12,
            'quarterly' => (float) $this->amount * 4,
            'semi_annually' => (float) $this->amount * 2,
            'annually' => (float) $this->amount,
            default => (float) $this->amount,
        };
    }

    /**
     * Boot method for model events.
     */
    protected static function booted()
    {
        static::saving(function ($item) {
            $item->annual_amount = $item->calculateAnnualAmount();
        });

        static::saved(function ($item) {
            if ($item->feeStructure) {
                $item->feeStructure->recalculateTotalAnnualAmount();
            }
        });

        static::deleted(function ($item) {
            if ($item->feeStructure) {
                $item->feeStructure->recalculateTotalAnnualAmount();
            }
        });
    }
}


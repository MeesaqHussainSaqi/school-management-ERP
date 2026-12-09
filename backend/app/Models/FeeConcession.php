<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class FeeConcession extends BaseModel
{
    use HasFactory, SoftDeletes, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'fee_concessions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'student_enrollment_id',
        'fee_discount_id',
        'academic_year',
        'concession_type',
        'applicable_months',
        'applicable_fee_type_ids',
        'valid_from',
        'valid_to',
        'approved_by',
        'approval_date',
        'remarks',
        'status',
        'rejection_reason',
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
        'applicable_months' => 'array',
        'applicable_fee_type_ids' => 'array',
        'valid_from' => 'date',
        'valid_to' => 'date',
        'approval_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Concession type options
     */
    public const CONCESSION_TYPES = [
        'full_year',
        'specific_months',
        'specific_fees'
    ];

    /**
     * Status options
     */
    public const STATUSES = [
        'pending',
        'approved',
        'rejected',
        'expired',
        'cancelled'
    ];

    /**
     * Get the student enrollment.
     */
    public function studentEnrollment()
    {
        return $this->belongsTo(StudentEnrollment::class);
    }

    /**
     * Get the fee discount.
     */
    public function feeDiscount()
    {
        return $this->belongsTo(FeeDiscount::class);
    }

    /**
     * Get the user who approved the concession.
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Check if concession is applicable for a given month.
     */
    public function isApplicableForMonth(int $month): bool
    {
        if ($this->concession_type === 'full_year') {
            return true;
        }

        if ($this->concession_type === 'specific_months' && is_array($this->applicable_months)) {
            return in_array($month, $this->applicable_months);
        }

        return true;
    }

    /**
     * Check if concession is applicable for a given fee type.
     */
    public function isApplicableForFeeType(int $feeTypeId): bool
    {
        if ($this->concession_type === 'full_year') {
            return true;
        }

        if ($this->concession_type === 'specific_fees' && is_array($this->applicable_fee_type_ids)) {
            return in_array($feeTypeId, $this->applicable_fee_type_ids);
        }

        return true;
    }

    /**
     * Check if concession is currently valid.
     */
    public function isValid(): bool
    {
        $now = now()->toDateString();
        
        if ($this->status !== 'approved') {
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
}


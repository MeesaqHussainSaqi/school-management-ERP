<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class FeeStructure extends BaseModel
{
    use HasFactory, SoftDeletes, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'fee_structures';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'school_id',
        'campus_id',
        'class_id',
        'academic_year',
        'name',
        'description',
        'effective_from',
        'effective_to',
        'total_annual_amount',
        // 'is_active',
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
        'effective_from' => 'date',
        'effective_to' => 'date',
        'total_annual_amount' => 'decimal:2',
        // 'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Status options
     */
    public const STATUSES = [
        'draft',
        'active',
        'inactive',
        'archived'
    ];

    /**
     * Get the school that owns the fee structure.
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the campus that the fee structure belongs to.
     */
    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    /**
     * Get the class that the fee structure belongs to.
     */
    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Get the section that the fee structure belongs to.
     */

    /**
     * Get the fee structure items.
     */
    public function items()
    {
        return $this->hasMany(FeeStructureItem::class)->orderBy('display_order');
    }

    /**
     * Get the student fee allocations using this structure.
     */
    public function studentAllocations()
    {
        return $this->hasManyThrough(
            StudentFeeAllocation::class,
            FeeStructureItem::class,
            'fee_structure_id',
            'fee_structure_item_id'
        );
    }

    /**
     * Recalculate total annual amount from items.
     */
    public function recalculateTotalAnnualAmount(): void
    {
        $this->total_annual_amount = $this->items()->sum('annual_amount');
        $this->saveQuietly();
    }
}


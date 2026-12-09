<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LateFeeRule extends BaseModel
{

    protected $table = 'late_fee_rules';
    public static array $filterable = ['campus_id','school_id','name','type'];
    protected $fillable = [
        'school_id',
        'campus_id',

        // Rule Info
        'name',
        'type',

        // Main Value
        'value',

        // Slab Settings
        'slabs',

        // Limits
        'max_days',
        'max_limit',

        // Status
        'status',

        // Default Columns
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'max_limit' => 'decimal:2',
        'slabs' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function school()
    {
        return $this->belongsTo(\App\Models\School::class);
    }

    public function campus()
    {
        return $this->belongsTo(\App\Models\Campus::class);
    }
    public function feeStructureItem()
    {
        return $this->belongsTo(\App\Models\FeeStructureItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isSlab(): bool
    {
        return $this->type === 'Slab';
    }

    public function isDaily(): bool
    {
        return in_array($this->type, [
            'Daily Fixed Amount',
            'Daily Percentage',
        ]);
    }

    public function hasLimit(): bool
    {
        return !is_null($this->max_days) ||
               !is_null($this->max_limit);
    }
}
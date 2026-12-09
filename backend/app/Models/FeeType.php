<?php

namespace App\Models;

use App\Models\LOV\FeeCategories;
use App\Models\LOV\FeeFrequencies;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class FeeType extends BaseModel
{
    use HasFactory, SoftDeletes, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'fee_types';
    public static array $filterable = ['campus_id','school_id','name'];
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
        'category_id',
        'description',
        'is_refundable',
        'is_optional',
        'is_prorated',
        'gl_account_code',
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
        'is_refundable' => 'boolean',
        'is_optional' => 'boolean',
        'is_prorated' => 'boolean',
        'display_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Category options
     */
    public const CATEGORIES = [
        'academic',
        'transport',
        'hostel',
        'extra_curricular',
        'admission',
        'examination',
        'library',
        'laboratory',
        'sports',
        'other'
    ];

    /**
     * Frequency options
     */
    public const FREQUENCIES = [
        'One Time',
        'Monthly',
        'Quarterly',
        'Semi Annually',
        'Annually'
    ];

    /**
     * Get the school that owns the fee type.
     */
    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    /**
     * Get the fee structure items that use this fee type.
     */
    public function feeStructureItems()
    {
        return $this->hasOne(FeeStructureItem::class);
    }
    public function category()
    {
        return $this->belongsTo(FeeCategories::class, 'category_id');
    }
}



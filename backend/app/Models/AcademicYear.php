<?php

namespace App\Models;

use App\Traits\HasAuditColumns;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcademicYear extends Model
{
    use SoftDeletes, HasAuditColumns;

    protected $fillable = [
        'school_id',
        'campus_id',
        'year_label',
        'start_date',
        'end_date',
        'is_current',
        'status',
        'remarks',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_current' => 'boolean',
    ];
    public const STATUSES = [
        'upcoming', 'active', 'completed', 'archived'
    ];

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
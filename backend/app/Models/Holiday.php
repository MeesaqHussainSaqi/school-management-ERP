<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Holiday extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $table = 'holidays';

    protected $fillable = [
        'campus_id',
        'academic_year',
        'title',
        'start_date',
        'end_date',
        'holiday_type',
        'description',
        'is_recurring',
        'applies_to_classes',
        'applies_to_all',
        'color_code',
        'is_active',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_recurring' => 'boolean',
        'applies_to_classes' => 'array',
        'applies_to_all' => 'boolean',
        'is_active' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the campus.
     */
    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    /**
     * Scope to filter by campus.
     */
    public function scopeByCampus($query, $campusId)
    {
        return $query->where('campus_id', $campusId);
    }

    /**
     * Scope to filter by academic year.
     */
    public function scopeByAcademicYear($query, $academicYear)
    {
        return $query->where('academic_year', $academicYear);
    }

    /**
     * Scope to filter active holidays.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by holiday type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('holiday_type', $type);
    }

    /**
     * Scope to get holidays in date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->where(function ($q) use ($startDate, $endDate) {
            $q->whereBetween('start_date', [$startDate, $endDate])
              ->orWhereBetween('end_date', [$startDate, $endDate])
              ->orWhere(function ($q2) use ($startDate, $endDate) {
                  $q2->where('start_date', '<=', $startDate)
                     ->where('end_date', '>=', $endDate);
              });
        });
    }

    /**
     * Check if holiday applies to a specific class.
     */
    public function appliesToClass($classId)
    {
        if ($this->applies_to_all) {
            return true;
        }

        if (is_array($this->applies_to_classes)) {
            return in_array($classId, $this->applies_to_classes);
        }

        return false;
    }

    /**
     * Get the duration in days.
     */
    public function getDurationAttribute()
    {
        if (!$this->end_date) {
            return 1;
        }

        return $this->start_date->diffInDays($this->end_date) + 1;
    }
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassAttendance extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $table = 'class_attendances';

    protected $fillable = [
        'campus_id',
        'academic_year',
        'class_id',
        'section_id',
        'subject_id',
        'teacher_id',
        'date',
        'period_number',
        'session_name',
        'total_students',
        'present_count',
        'absent_count',
        'late_count',
        'leave_count',
        'remarks',
        'start_time',
        'end_time',
        'is_completed',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'date' => 'date',
        'period_number' => 'integer',
        'total_students' => 'integer',
        'present_count' => 'integer',
        'absent_count' => 'integer',
        'late_count' => 'integer',
        'leave_count' => 'integer',
        'is_completed' => 'boolean',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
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
     * Get the class.
     */
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Get the section.
     */
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Get the subject (if applicable).
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the teacher.
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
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
     * Scope to filter by date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope for completed attendance.
     */
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    /**
     * Scope for pending attendance.
     */
    public function scopePending($query)
    {
        return $query->where('is_completed', false);
    }
}


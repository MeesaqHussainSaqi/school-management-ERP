<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attendance extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $table = 'attendances';

    protected $fillable = [
        'campus_id',
        'academic_year',
        'student_id',
        'class_id',
        'section_id',
        'date',
        'attendance_status',
        'status',
        'attendance_type',
        'period_number',
        'marked_by',
        'marked_at',
        'remarks',
        'biometric_log_id',
        'parent_notified_at',
        'parent_notification_sent',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'date' => 'date',
        'marked_at' => 'datetime',
        'parent_notified_at' => 'datetime',
        'parent_notification_sent' => 'boolean',
        'period_number' => 'integer',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the campus that owns the attendance.
     */
    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    /**
     * Get the student profile.
     */
    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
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
     * Get the teacher/staff who marked the attendance.
     */
    public function markedBy()
    {
        return $this->belongsTo(User::class, 'marked_by');
    }

    /**
     * Get the biometric log if linked.
     */
    public function biometricLog()
    {
        return $this->belongsTo(BiometricLog::class);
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
     * Scope to filter by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for present students.
     */
    public function scopePresent($query)
    {
        return $query->where('status', 'present');
    }

    /**
     * Scope for absent students.
     */
    public function scopeAbsent($query)
    {
        return $query->where('status', 'absent');
    }

    /**
     * Scope for daily attendance.
     */
    public function scopeDaily($query)
    {
        return $query->where('attendance_type', 'daily');
    }

    /**
     * Scope for class-wise attendance.
     */
    public function scopeClassWise($query)
    {
        return $query->where('attendance_type', 'class_wise');
    }
}


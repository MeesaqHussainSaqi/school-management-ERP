<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentAcademicRecord extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_profile_id',
        'enrollment_id',
        'school_id',
        'campus_id',
        'class_id',
        'section_id',
        'academic_year',
        'term',
        'exam_type',
        'total_marks',
        'obtained_marks',
        'percentage',
        'grade',
        'class_rank',
        'section_rank',
        'total_working_days',
        'days_present',
        'days_absent',
        'attendance_percentage',
        'conduct',
        'teacher_remarks',
        'principal_remarks',
        'result_status',
        'is_promoted',
        'result_date',
        'achievements',
        'extra_curricular_performance',
        'subject_wise_marks',
        'remarks',
        'settings',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'result_date' => 'date',
        'is_promoted' => 'boolean',
        'total_marks' => 'decimal:2',
        'obtained_marks' => 'decimal:2',
        'percentage' => 'decimal:2',
        'attendance_percentage' => 'decimal:2',
        'achievements' => 'array',
        'extra_curricular_performance' => 'array',
        'subject_wise_marks' => 'array',
        'settings' => 'array',
        'deleted_at' => 'datetime',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    /**
     * Get the student profile
     */
    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class, 'student_profile_id');
    }

    /**
     * Get the enrollment
     */
    public function enrollment()
    {
        return $this->belongsTo(StudentEnrollment::class, 'enrollment_id');
    }

    /**
     * Get the school
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the campus
     */
    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    /**
     * Get the class
     */
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Get the section
     */
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Get promotions linked to this academic record
     */
    public function promotions()
    {
        return $this->hasMany(StudentPromotion::class, 'academic_record_id');
    }

    // ============================================
    // HELPER METHODS
    // ============================================

    /**
     * Calculate and set percentage
     */
    public function calculatePercentage()
    {
        if ($this->total_marks > 0) {
            $this->percentage = ($this->obtained_marks / $this->total_marks) * 100;
        }
        return $this;
    }

    /**
     * Calculate and set attendance percentage
     */
    public function calculateAttendancePercentage()
    {
        if ($this->total_working_days > 0) {
            $this->attendance_percentage = ($this->days_present / $this->total_working_days) * 100;
        }
        return $this;
    }

    /**
     * Check if student passed
     */
    public function isPassed()
    {
        return $this->result_status === 'promoted' || $this->is_promoted;
    }

    /**
     * Get grade based on percentage
     */
    public static function calculateGrade($percentage)
    {
        if ($percentage >= 90) return 'A+';
        if ($percentage >= 80) return 'A';
        if ($percentage >= 70) return 'B';
        if ($percentage >= 60) return 'C';
        if ($percentage >= 50) return 'D';
        return 'F';
    }

    /**
     * Set grade automatically based on percentage
     */
    public function autoSetGrade()
    {
        if ($this->percentage !== null) {
            $this->grade = static::calculateGrade($this->percentage);
        }
        return $this;
    }
}







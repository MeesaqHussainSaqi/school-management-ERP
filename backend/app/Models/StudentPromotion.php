<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentPromotion extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_profile_id',
        'from_enrollment_id',
        'to_enrollment_id',
        'school_id',
        'campus_id',
        'from_class_id',
        'from_section_id',
        'from_academic_year',
        'to_class_id',
        'to_section_id',
        'to_academic_year',
        'promotion_type',
        'promotion_date',
        'academic_record_id',
        'percentage',
        'grade',
        'class_rank',
        'attendance_percentage',
        'status',
        'approved_by',
        'approved_date',
        'conditions',
        'conditions_met',
        'conditions_review_date',
        'remarks',
        'principal_remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'promotion_date' => 'date',
        'approved_date' => 'date',
        'conditions_review_date' => 'date',
        'percentage' => 'decimal:2',
        'attendance_percentage' => 'decimal:2',
        'conditions' => 'array',
        'conditions_met' => 'boolean',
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
     * Get the from enrollment
     */
    public function fromEnrollment()
    {
        return $this->belongsTo(StudentEnrollment::class, 'from_enrollment_id');
    }

    /**
     * Get the to enrollment
     */
    public function toEnrollment()
    {
        return $this->belongsTo(StudentEnrollment::class, 'to_enrollment_id');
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
     * Get the from class
     */
    public function fromClass()
    {
        return $this->belongsTo(SchoolClass::class, 'from_class_id');
    }

    /**
     * Get the from section
     */
    public function fromSection()
    {
        return $this->belongsTo(Section::class, 'from_section_id');
    }

    /**
     * Get the to class
     */
    public function toClass()
    {
        return $this->belongsTo(SchoolClass::class, 'to_class_id');
    }

    /**
     * Get the to section
     */
    public function toSection()
    {
        return $this->belongsTo(Section::class, 'to_section_id');
    }

    /**
     * Get the academic record
     */
    public function academicRecord()
    {
        return $this->belongsTo(StudentAcademicRecord::class, 'academic_record_id');
    }

    /**
     * Get the user who approved
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // ============================================
    // HELPER METHODS
    // ============================================

    /**
     * Check if promotion is regular
     */
    public function isRegular()
    {
        return $this->promotion_type === 'regular';
    }

    /**
     * Check if student was detained
     */
    public function isDetained()
    {
        return $this->promotion_type === 'detained';
    }

    /**
     * Check if promotion is conditional
     */
    public function isConditional()
    {
        return $this->promotion_type === 'conditional';
    }

    /**
     * Check if promotion is completed
     */
    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    /**
     * Approve the promotion
     */
    public function approve($approvedBy)
    {
        $this->status = 'approved';
        $this->approved_by = $approvedBy;
        $this->approved_date = now();
        $this->save();

        return $this;
    }

    /**
     * Complete the promotion
     */
    public function complete()
    {
        if (!in_array($this->status, ['approved', 'pending'])) {
            throw new \Exception('Only approved or pending promotions can be completed');
        }

        $this->status = 'completed';
        $this->save();

        return $this;
    }

    /**
     * Check if conditions are satisfied for conditional promotion
     */
    public function checkConditions()
    {
        if (!$this->isConditional()) {
            return true;
        }

        return $this->conditions_met;
    }
}







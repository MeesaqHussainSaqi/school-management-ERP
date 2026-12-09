<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentTransfer extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_profile_id',
        'from_enrollment_id',
        'to_enrollment_id',
        'from_school_id',
        'from_campus_id',
        'from_class_id',
        'from_section_id',
        'to_school_id',
        'to_campus_id',
        'to_class_id',
        'to_section_id',
        'transfer_type',
        'transfer_date',
        'effective_date',
        'transfer_certificate_number',
        'transfer_reason',
        'status',
        'requested_by',
        'approved_by',
        'approved_date',
        'approval_remarks',
        'fee_cleared',
        'library_cleared',
        'hostel_cleared',
        'transport_cleared',
        'clearance_remarks',
        'transfer_certificate',
        'character_certificate',
        'other_documents',
        'remarks',
        'settings',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'transfer_date' => 'date',
        'effective_date' => 'date',
        'approved_date' => 'date',
        'fee_cleared' => 'boolean',
        'library_cleared' => 'boolean',
        'hostel_cleared' => 'boolean',
        'transport_cleared' => 'boolean',
        'other_documents' => 'array',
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
     * Get the from school
     */
    public function fromSchool()
    {
        return $this->belongsTo(School::class, 'from_school_id');
    }

    /**
     * Get the from campus
     */
    public function fromCampus()
    {
        return $this->belongsTo(Campus::class, 'from_campus_id');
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
     * Get the to school
     */
    public function toSchool()
    {
        return $this->belongsTo(School::class, 'to_school_id');
    }

    /**
     * Get the to campus
     */
    public function toCampus()
    {
        return $this->belongsTo(Campus::class, 'to_campus_id');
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
     * Get the user who requested the transfer
     */
    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    /**
     * Get the user who approved the transfer
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // ============================================
    // HELPER METHODS
    // ============================================

    /**
     * Check if transfer is completed
     */
    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    /**
     * Check if transfer is approved
     */
    public function isApproved()
    {
        return $this->status === 'approved';
    }

    /**
     * Check if all clearances are done
     */
    public function isFullyCleared()
    {
        return $this->fee_cleared 
            && $this->library_cleared 
            && $this->hostel_cleared 
            && $this->transport_cleared;
    }

    /**
     * Approve the transfer
     */
    public function approve($approvedBy, $remarks = null)
    {
        $this->status = 'approved';
        $this->approved_by = $approvedBy;
        $this->approved_date = now();
        $this->approval_remarks = $remarks;
        $this->save();

        return $this;
    }

    /**
     * Complete the transfer
     */
    public function complete()
    {
        if (!$this->isApproved()) {
            throw new \Exception('Transfer must be approved before completion');
        }

        $this->status = 'completed';
        $this->save();

        return $this;
    }
}







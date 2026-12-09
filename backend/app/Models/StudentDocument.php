<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentDocument extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_profile_id',
        'enrollment_id',
        'document_type',
        // 'document_title',
        'document_description',
        'document_number',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'issue_date',
        'expiry_date',
        'issued_by',
        'is_verified',
        'verified_by',
        'verified_date',
        'verification_remarks',
        'status',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'verified_date' => 'date',
        'is_verified' => 'boolean',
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
     * Get the enrollment (if enrollment-specific)
     */
    public function enrollment()
    {
        return $this->belongsTo(StudentEnrollment::class, 'enrollment_id');
    }

    /**
     * Get the user who verified the document
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // ============================================
    // HELPER METHODS
    // ============================================

    /**
     * Check if document is expired
     */
    public function isExpired()
    {
        return $this->expiry_date && $this->expiry_date < now();
    }

    /**
     * Check if document is verified
     */
    public function isVerified()
    {
        return $this->is_verified;
    }

    /**
     * Verify the document
     */
    public function verify($verifiedBy, $remarks = null)
    {
        $this->is_verified = true;
        $this->verified_by = $verifiedBy;
        $this->verified_date = now();
        $this->verification_remarks = $remarks;
        $this->save();

        return $this;
    }

    /**
     * Get file size in human readable format
     */
    public function getFileSizeHumanAttribute()
    {
        if (!$this->file_size) {
            return null;
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->file_size;
        $unit = 0;

        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }

        return round($size, 2) . ' ' . $units[$unit];
    }

    /**
     * Get full file URL
     */
    public function getFileUrlAttribute()
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }
}







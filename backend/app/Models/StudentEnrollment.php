<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentEnrollment extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_profile_id',
        'school_id',
        'campus_id',
        'class_id',
        'section_id',
        'admission_number',
        'roll_number',
        'academic_year',
        'enrollment_date',
        'enrollment_end_date',
        'enrollment_type',
        'previous_enrollment_id',
        'previous_school_name',
        'previous_school_details',
        'status',
        'is_current',
        'left_date',
        'leaving_reason',
        'leaving_certificate_number',
        'leaving_certificate_date',
        'fee_discount_percentage',
        'fee_discount_reason',
        'is_scholarship',
        'scholarship_type',
        'scholarship_amount',
        'transport_required',
        'pickup_point',
        'drop_point',
        'route_number',
        'current_address',
        'extra_curricular_activities',
        'remarks',
        'settings',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'enrollment_date' => 'date',
        'enrollment_end_date' => 'date',
        'left_date' => 'date',
        'leaving_certificate_date' => 'date',
        'is_current' => 'boolean',
        'is_scholarship' => 'boolean',
        'transport_required' => 'boolean',
        'fee_discount_percentage' => 'decimal:2',
        'scholarship_amount' => 'decimal:2',
        'extra_curricular_activities' => 'array',
        'settings' => 'array',
        'deleted_at' => 'datetime',
    ];
    public static function allowedRelations(): array
    {
        return [
            'studentProfile',
            'school',
            'campus',
            'schoolClass',
            'section',
            'previousEnrollment',
            'nextEnrollment',
            'academicRecords',
            'promotionsFrom',
            'promotionsTo',
            'transfersFrom',
            'transfersTo',
            'documents',
        ];
    }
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
     * Get previous enrollment
     */
    public function previousEnrollment()
    {
        return $this->belongsTo(StudentEnrollment::class, 'previous_enrollment_id');
    }

    /**
     * Get next enrollment (if promoted/transferred)
     */
    public function nextEnrollment()
    {
        return $this->hasOne(StudentEnrollment::class, 'previous_enrollment_id');
    }

    /**
     * Get all academic records for this enrollment
     */
    public function academicRecords()
    {
        return $this->hasMany(StudentAcademicRecord::class, 'enrollment_id');
    }

    /**
     * Get promotions from this enrollment
     */
    public function promotionsFrom()
    {
        return $this->hasMany(StudentPromotion::class, 'from_enrollment_id');
    }

    /**
     * Get promotions to this enrollment
     */
    public function promotionsTo()
    {
        return $this->hasMany(StudentPromotion::class, 'to_enrollment_id');
    }

    /**
     * Get transfers from this enrollment
     */
    public function transfersFrom()
    {
        return $this->hasMany(StudentTransfer::class, 'from_enrollment_id');
    }

    /**
     * Get transfers to this enrollment
     */
    public function transfersTo()
    {
        return $this->hasMany(StudentTransfer::class, 'to_enrollment_id');
    }

    /**
     * Get documents specific to this enrollment
     */
    public function documents()
    {
        return $this->hasMany(StudentDocument::class, 'enrollment_id');
    }

    // ============================================
    // HELPER METHODS
    // ============================================

    /**
     * Check if this is an active enrollment
     */
    public function isActive()
    {
        return $this->is_current && $this->status === 'active';
    }

    /**
     * Mark enrollment as current
     */
    public function markAsCurrent()
    {
        // First, set all other enrollments for this student as not current
        static::where('student_profile_id', $this->student_profile_id)
            ->where('id', '!=', $this->id)
            ->update(['is_current' => false]);

        $this->is_current = true;
        $this->status = 'active';
        $this->save();

        return $this;
    }

    /**
     * End this enrollment
     */
    public function endEnrollment($reason = null, $endDate = null)
    {
        $this->is_current = false;
        $this->enrollment_end_date = $endDate ?? now();
        $this->left_date = $endDate ?? now();
        $this->leaving_reason = $reason;
        $this->save();

        return $this;
    }

    /**
     * Get duration of enrollment in days
     */
    public function getDurationAttribute()
    {
        $endDate = $this->enrollment_end_date ?? now();
        return $this->enrollment_date->diffInDays($endDate);
    }
}







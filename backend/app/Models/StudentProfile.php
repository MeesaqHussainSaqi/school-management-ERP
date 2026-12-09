<?php

namespace App\Models;

use App\Models\LOV\City;
use App\Models\LOV\Country;
use App\Models\LOV\Province;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentProfile extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_unique_id',
        'first_name',
        'middle_name',
        'last_name',
        'father_name',
        'mother_name',
        'date_of_birth',
        'gender',
        'blood_group',
        'birth_place',
        'cnic_b_form',
        'passport_number',
        'nationality',
        'religion',
        'mother_tongue',
        'student_email',
        'student_phone',
        'permanent_address',
        'city_id',
        'province_id',
        'country_id',
        'medical_conditions',
        'allergies',
        'special_needs',
        'disabilities',
        'student_photo',
        // 'birth_certificate',
        // 'cnic_b_form_copy',
        'status',
        'remarks',
        'settings',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'settings' => 'array',
        'deleted_at' => 'datetime',
    ];

    public static function allowedRelations(): array
    {
        return [
            'enrollments',
            'currentEnrollment',
            'guardians',
            'documents'
        ];
    }
    // ============================================
    // RELATIONSHIPS
    // ============================================

    /**
     * Get all enrollments for this student
     */
    public function enrollments()
    {
        return $this->hasMany(StudentEnrollment::class, 'student_profile_id');
    }

    /**
     * Get the current active enrollment
     */
    public function currentEnrollment()
    {
        return $this->hasOne(StudentEnrollment::class, 'student_profile_id')
            ->where('is_current', true)
            ->where('status', 'active');
    }

    /**
     * Get all academic records
     */
    public function academicRecords()
    {
        return $this->hasMany(StudentAcademicRecord::class, 'student_profile_id');
    }

    /**
     * Get all guardians
     */
    public function guardians()
    {
        return $this->hasMany(StudentGuardian::class, 'student_profile_id');
    }

    /**
     * Get primary guardian
     */
    public function primaryGuardian()
    {
        return $this->hasOne(StudentGuardian::class, 'student_profile_id')
            ->where('guardian_type', 'primary')
            ->where('status', 'active');
    }

    /**
     * Get all transfers
     */
    public function transfers()
    {
        return $this->hasMany(StudentTransfer::class, 'student_profile_id');
    }

    /**
     * Get all promotions
     */
    public function promotions()
    {
        return $this->hasMany(StudentPromotion::class, 'student_profile_id');
    }

    /**
     * Get all documents
     */
    public function documents()
    {
        return $this->hasMany(StudentDocument::class, 'student_profile_id');
    }

    /**
     * Get the city
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Get the province
     */
    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    /**
     * Get the country
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    // ============================================
    // HELPER METHODS
    // ============================================

    /**
     * Get full name of the student
     */
    public function getFullNameAttribute()
    {
        $parts = array_filter([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
        ]);
        
        return implode(' ', $parts);
    }

    /**
     * Get age of the student
     */
    public function getAgeAttribute()
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    /**
     * Check if student has any active enrollment
     */
    public function hasActiveEnrollment()
    {
        return $this->currentEnrollment()->exists();
    }

    /**
     * Get complete academic history across all schools
     */
    public function getAcademicHistory()
    {
        return $this->academicRecords()
            ->with(['enrollment', 'school', 'campus', 'schoolClass', 'section'])
            ->orderBy('academic_year', 'desc')
            ->orderBy('term', 'desc')
            ->get();
    }

    /**
     * Get enrollment history
     */
    public function getEnrollmentHistory()
    {
        return $this->enrollments()
            ->with(['school', 'campus', 'schoolClass', 'section'])
            ->orderBy('enrollment_date', 'desc')
            ->get();
    }
}




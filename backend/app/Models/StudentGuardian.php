<?php

namespace App\Models;

use App\Models\LOV\City;
use App\Models\LOV\Country;
use App\Models\LOV\Province;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentGuardian extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_profile_id',
        'guardian_name',
        'relation',
        'guardian_type',
        'is_primary_contact',
        'cnic',
        'passport_number',
        'nationality',
        'phone',
        'alternate_phone',
        'email',
        'whatsapp',
        'occupation',
        'employer_name',
        'office_address',
        'office_phone',
        'monthly_income',
        'residential_address',
        'city_id',
        'province_id',
        'country_id',
        'education_level',
        'can_pickup_student',
        'is_authorized_for_decisions',
        'receive_notifications',
        'photo',
        'cnic_copy',
        'status',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_primary_contact' => 'boolean',
        'can_pickup_student' => 'boolean',
        'is_authorized_for_decisions' => 'boolean',
        'receive_notifications' => 'boolean',
        'monthly_income' => 'decimal:2',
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
     * Check if this is the primary guardian
     */
    public function isPrimary()
    {
        return $this->guardian_type === 'primary';
    }

    /**
     * Check if this guardian can be contacted
     */
    public function canContact()
    {
        return $this->status === 'active' && $this->receive_notifications;
    }

    /**
     * Get formatted contact information
     */
    public function getContactInfo()
    {
        return [
            'name' => $this->guardian_name,
            'phone' => $this->phone,
            'alternate_phone' => $this->alternate_phone,
            'email' => $this->email,
            'whatsapp' => $this->whatsapp,
            'relation' => $this->relation,
        ];
    }
}







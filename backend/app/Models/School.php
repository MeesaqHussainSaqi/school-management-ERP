<?php

namespace App\Models;

use App\Models\LOV\Country;
use App\Traits\HasAuditColumns;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class School extends BaseModel
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'name',
        'school_code',
        // 'school_type',
        'country_id',
        'registration_number',
        'established_date',
        'logo',
        'website',
        'central_email',
        'central_phone',
        'status',
        'time_zone',
        'date_format',
        'settings',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'established_date' => 'date',
        'settings' => 'array',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the campuses for the school.
     */
    public function campuses()
    {
        return $this->hasMany(Campus::class);
    }

    /**
     * Get the main campus for the school.
     */
    public function mainCampus()
    {
        return $this->hasOne(Campus::class)->where('is_main_campus', true);
    }

    /**
     * Get the users belonging to this school.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the classes belonging to this school.
     */
    public function classes()
    {
        return $this->hasMany(SchoolClass::class);
    }

    /**
     * Get the sections belonging to this school.
     */
    public function sections()
    {
        return $this->hasMany(Section::class);
    }

    /**
     * Get the country the school belongs to.
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get the staff mappings for this school.
     */
    public function staffMappings()
    {
        return $this->hasMany(StaffSchoolMapping::class);
    }
}


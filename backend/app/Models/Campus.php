<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Campus extends BaseModel
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $table = 'campuses';

    protected $fillable = [
        'school_id',
        'name',
        'campus_code',
        'campus_type',
        'is_main_campus',
        'email',
        'phone',
        'address',
        'city_id',
        'province_id',
        'country_id',
        'latitude',
        'longitude',
        'classroom_count',
        'established_date',
        'time_zone',
        'date_format',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_main_campus' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'classroom_count' => 'integer',
        'established_date' => 'date',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the school that owns the campus.
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the users belonging to this campus.
     */
    public function users()
    {
        return $this->hasMany(User::class, 'campus_id');
    }

    /**
     * Get the classes belonging to this campus.
     */
    public function classes()
    {
        return $this->hasMany(SchoolClass::class, 'campus_id');
    }

    /**
     * Get the sections belonging to this campus.
     */
    public function sections()
    {
        return $this->hasMany(Section::class, 'campus_id');
    }

    /**
     * Get the city that the campus belongs to.
     */
    public function city()
    {
        return $this->belongsTo(\App\Models\LOV\City::class, 'city_id');
    }

    /**
     * Get the province that the campus belongs to.
     */
    public function province()
    {
        return $this->belongsTo(\App\Models\LOV\Province::class, 'province_id');
    }

    /**
     * Get the country that the campus belongs to.
     */
    public function country()
    {
        return $this->belongsTo(\App\Models\LOV\Country::class, 'country_id');
    }
}
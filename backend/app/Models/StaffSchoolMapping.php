<?php

namespace App\Models;

use App\Models\LOV\Designation;
use App\Traits\HasAuditColumns;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Models\Role;

class StaffSchoolMapping extends Model
{
    use HasFactory, SoftDeletes, HasAuditColumns;

    protected $table = 'staff_school_mappings';

    protected $fillable = [
        'user_id',
        'school_id',
        'campus_id',
        'designation_id',
        'employment_type',
        'started_at',
        'ended_at',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'started_at' => 'date',
        'ended_at' => 'date',
    ];

    /**
     * Get the user associated with this staff mapping.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the school associated with this staff mapping.
     */
    public function school()
    {
        return $this->belongsTo(School::class,'school_id');
    }

    /**
     * Get the campus associated with this staff mapping.
     */
    public function campus()
    {
        return $this->belongsTo(Campus::class, 'campus_id');
    }

    /**
     * Get the designation associated with this staff mapping.
     */
    public function designation()
    {
        return $this->belongsTo(Designation::class, 'designation_id');
    }
    /**
     * Get the user role in campus associated with this staff mapping from model_has_roles.
     */
    public function role()
    {
        return $this->belongsToMany(
            Role::class,
            'model_has_roles',
            'model_id',
            'role_id',
            'user_id',
            'id'
        );
    }
}

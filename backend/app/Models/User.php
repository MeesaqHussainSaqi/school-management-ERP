<?php

namespace App\Models;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\LOV\UserType;
use App\Traits\HasAuditColumns;
use App\Traits\HasCampusRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasPermissions;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasRoles, HasCampusRoles, HasPermissions, HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasAuditColumns;

    protected $guard_name = 'sanctum';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'personal_email',
        'password',
        'phone',
        'address',
        'last_login_at',
        'is_super_admin',
        'status',
        'deleted_at',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_super_admin' => 'boolean',
    ];
    
    public function setCurrentCampus(int $campusId): void
    {
        setPermissionsTeamId($campusId);
    }
    
    public function isSuperAdmin(): bool
    {
        return (bool) $this->is_super_admin;
    }

    /**
     * Get the staff school mappings for this user.
     */
    public function staffSchoolMapping()
    {
        return $this->hasMany(StaffSchoolMapping::class);
    }

    /**
     * Get the current active staff mapping for this user.
     */
    public function activeStaffMapping()
    {
        return $this->hasOne(StaffSchoolMapping::class)->where('status', 'active');
    }
    // public function roles()
    // {
    //     return $this->belongsToMany(
    //         Role::class,
    //         'model_has_roles', // pivot table name
    //         'model_id',
    //         'role_id'
    //     )
    //     ->withPivot('campus_id') // this will let you filter roles based on the team_id (campus)
    //     ->wherePivot('campus_id', $this->campus_id); // filter roles by campus (team)
    // }
}

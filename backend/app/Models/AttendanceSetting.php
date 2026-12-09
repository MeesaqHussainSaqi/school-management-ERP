<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttendanceSetting extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $table = 'attendance_settings';

    protected $fillable = [
        'campus_id',
        'academic_year',
        'default_type',
        'enable_daily_attendance',
        'enable_class_wise_attendance',
        'attendance_start_time',
        'attendance_end_time',
        'grace_period_minutes',
        'half_day_threshold',
        'allow_backdated_marking',
        'max_backdate_days',
        'require_remarks_for_absent',
        'require_remarks_for_late',
        'auto_mark_absent_after_cutoff',
        'auto_absent_cutoff_time',
        'send_parent_notification',
        'notify_on_absent',
        'notify_on_late',
        'notification_channels',
        'minimum_attendance_percentage',
        'enforce_minimum_attendance',
        'low_attendance_action',
        'require_leave_approval',
        'max_casual_leaves',
        'max_sick_leaves',
        'enable_biometric_attendance',
        'biometric_auto_mark',
        'biometric_settings',
        'custom_settings',
        'is_active',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'enable_daily_attendance' => 'boolean',
        'enable_class_wise_attendance' => 'boolean',
        'grace_period_minutes' => 'integer',
        'half_day_threshold' => 'integer',
        'allow_backdated_marking' => 'boolean',
        'max_backdate_days' => 'integer',
        'require_remarks_for_absent' => 'boolean',
        'require_remarks_for_late' => 'boolean',
        'auto_mark_absent_after_cutoff' => 'boolean',
        'send_parent_notification' => 'boolean',
        'notify_on_absent' => 'boolean',
        'notify_on_late' => 'boolean',
        'notification_channels' => 'array',
        'minimum_attendance_percentage' => 'decimal:2',
        'enforce_minimum_attendance' => 'boolean',
        'require_leave_approval' => 'boolean',
        'max_casual_leaves' => 'integer',
        'max_sick_leaves' => 'integer',
        'enable_biometric_attendance' => 'boolean',
        'biometric_auto_mark' => 'boolean',
        'biometric_settings' => 'array',
        'custom_settings' => 'array',
        'is_active' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the campus.
     */
    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    /**
     * Scope to filter by campus.
     */
    public function scopeByCampus($query, $campusId)
    {
        return $query->where('campus_id', $campusId);
    }

    /**
     * Scope to filter by academic year.
     */
    public function scopeByAcademicYear($query, $academicYear)
    {
        return $query->where('academic_year', $academicYear);
    }

    /**
     * Scope for active settings.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the active setting for a campus and academic year.
     */
    public static function getActiveSetting($campusId, $academicYear)
    {
        return static::where('campus_id', $campusId)
            ->where('academic_year', $academicYear)
            ->where('is_active', true)
            ->first();
    }
}


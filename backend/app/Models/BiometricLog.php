<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class BiometricLog extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $table = 'biometric_logs';

    protected $fillable = [
        'device_id',
        'campus_id',
        'user_id',
        'user_type',
        'biometric_id',
        'punch_time',
        'punch_date',
        'log_type',
        'verification_type',
        'verification_score',
        'is_verified',
        'is_processed',
        'processed_at',
        'processed_by',
        'attendance_id',
        'has_error',
        'error_type',
        'error_message',
        'raw_data',
        'remarks',
        'synced_at',
        'sync_batch_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'punch_time' => 'datetime',
        'punch_date' => 'date',
        'verification_score' => 'integer',
        'is_verified' => 'boolean',
        'is_processed' => 'boolean',
        'processed_at' => 'datetime',
        'has_error' => 'boolean',
        'raw_data' => 'array',
        'synced_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the device.
     */
    public function device()
    {
        return $this->belongsTo(BiometricDevice::class, 'device_id');
    }

    /**
     * Get the campus.
     */
    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    /**
     * Get the user (polymorphic - could be student or staff).
     */
    public function user()
    {
        if ($this->user_type === 'student') {
            return $this->belongsTo(StudentProfile::class, 'user_id');
        }
        
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the processed by user.
     */
    public function processedByUser()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Get the created attendance record.
     */
    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    /**
     * Scope to filter by campus.
     */
    public function scopeByCampus($query, $campusId)
    {
        return $query->where('campus_id', $campusId);
    }

    /**
     * Scope to filter by device.
     */
    public function scopeByDevice($query, $deviceId)
    {
        return $query->where('device_id', $deviceId);
    }

    /**
     * Scope for unprocessed logs.
     */
    public function scopeUnprocessed($query)
    {
        return $query->where('is_processed', false);
    }

    /**
     * Scope for processed logs.
     */
    public function scopeProcessed($query)
    {
        return $query->where('is_processed', true);
    }

    /**
     * Scope for logs with errors.
     */
    public function scopeWithErrors($query)
    {
        return $query->where('has_error', true);
    }

    /**
     * Scope for logs without errors.
     */
    public function scopeWithoutErrors($query)
    {
        return $query->where('has_error', false);
    }

    /**
     * Scope to filter by date.
     */
    public function scopeByDate($query, $date)
    {
        return $query->whereDate('punch_date', $date);
    }

    /**
     * Scope to filter by date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('punch_date', [$startDate, $endDate]);
    }

    /**
     * Mark as processed.
     */
    public function markAsProcessed($attendanceId = null, $processedBy = null)
    {
        $this->update([
            'is_processed' => true,
            'processed_at' => now(),
            'attendance_id' => $attendanceId,
            'processed_by' => $processedBy,
        ]);
    }

    /**
     * Mark as error.
     */
    public function markAsError($errorType, $errorMessage)
    {
        $this->update([
            'has_error' => true,
            'error_type' => $errorType,
            'error_message' => $errorMessage,
        ]);
    }
}


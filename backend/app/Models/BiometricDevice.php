<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class BiometricDevice extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $table = 'biometric_devices';

    protected $fillable = [
        'campus_id',
        'device_name',
        'device_code',
        'device_model',
        'serial_number',
        'location',
        'location_code',
        'ip_address',
        'port',
        'mac_address',
        'device_type',
        'purpose',
        'status',
        'last_sync_at',
        'auto_sync_enabled',
        'sync_interval_minutes',
        'configuration',
        'features',
        'remarks',
        'installation_date',
        'warranty_expiry_date',
        'vendor_name',
        'vendor_contact',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'last_sync_at' => 'datetime',
        'auto_sync_enabled' => 'boolean',
        'sync_interval_minutes' => 'integer',
        'configuration' => 'array',
        'features' => 'array',
        'installation_date' => 'date',
        'warranty_expiry_date' => 'date',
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
     * Get the biometric logs for this device.
     */
    public function logs()
    {
        return $this->hasMany(BiometricLog::class, 'device_id');
    }

    /**
     * Scope to filter by campus.
     */
    public function scopeByCampus($query, $campusId)
    {
        return $query->where('campus_id', $campusId);
    }

    /**
     * Scope for active devices.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for inactive devices.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Scope by device type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('device_type', $type);
    }

    /**
     * Scope by purpose.
     */
    public function scopeByPurpose($query, $purpose)
    {
        return $query->where('purpose', $purpose);
    }

    /**
     * Check if device is online.
     */
    public function isOnline()
    {
        return $this->status === 'active';
    }

    /**
     * Update last sync time.
     */
    public function updateLastSync()
    {
        $this->update(['last_sync_at' => now()]);
    }
}


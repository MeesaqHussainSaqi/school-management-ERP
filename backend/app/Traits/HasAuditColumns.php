<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;

trait HasAuditColumns
{
    /**
     * Boot the trait to attach model event listeners.
     */
    protected static function bootHasAuditColumns()
    {
        // Set created_by automatically
        static::creating(function ($model) {
            if (Auth::check() && $model->isFillable('created_by')) {
                $model->created_by = Auth::id();
            }

            // ✅ Ensure `updated_by` and `updated_at` are not set during creation
            if ($model->isFillable('updated_by')) {
                $model->updated_by = null;
            }

            $model->updated_at = null;
        });

        // Set updated_by automatically
        static::updating(function ($model) {
            if (Auth::id() && $model->isFillable('updated_by')) {
                $model->updated_by = Auth::id();
            }
        });

        // Handle soft delete: mark deleted_by, status = inactive
        static::deleting(function ($model) {
            if (!$model->isForceDeleting()) {
                if ($model->isFillable('deleted_by') && Auth::id()) {
                    $model->deleted_by = Auth::id();
                }
                
                if ($model->isFillable('status')) {
                    $model->status = 'inactive';
                }
                // $model->deleted_at = now();
                // Only touch deleted_at if the model actually soft-deletes
                if (static::usesSoftDeletes()) {
                    $model->deleted_at = now();
                }
                $model->saveQuietly(); // avoid recursion and updated_at changes
            }
        });
        // Only register restoring/restored if the model actually uses SoftDeletes -
        // that trait is what defines these static methods in the first place
        if (static::usesSoftDeletes()) {
            static::restoring(function ($model) {
                if ($model->isFillable('status')) {
                    $model->status = 'active';
                }
            });
        }

        // Handle restore: set status = active
        // static::restoring(function ($model) {
        //     if ($model->isFillable('status')) {
        //         $model->status = 'active';
        //     }
        // });
    }
    protected static function usesSoftDeletes(): bool
    {
        return in_array(SoftDeletes::class, class_uses_recursive(static::class), true);
    }
    /**
     * Common relationships for audit tracking
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    /**
     * Common query scopes
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }
}

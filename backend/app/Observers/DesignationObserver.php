<?php

namespace App\Observers;

use App\Models\LOV\Designation;
use Spatie\Permission\Models\Role;

class DesignationObserver
{
    /**
     * Handle the Designation "created" event.
     */
    public function created(Designation $designation): void
    {
        $role = Role::firstOrCreate(
            ['name' => $designation->name, 'guard_name' => 'web']
        );

        $designation->role_id = $role->id;
    }

    /**
     * Handle the Designation "updated" event.
     */
    public function updated(Designation $designation): void
    {
        if ($designation->isDirty('name')) {
            $role = Role::find($designation->role_id);

            if ($role) {
                $role->update(['name' => $designation->name]);
            } else {
                // role was deleted somehow, recreate it
                $newRole = Role::firstOrCreate(
                    ['name' => $designation->name, 'guard_name' => 'web']
                );
                $designation->role_id = $newRole->id;
            }
        }
    }

    /**
     * Handle the Designation "deleted" event.
     */
    public function deleted(Designation $designation): void
    {
        // Optional: delete role when designation is deleted
        Role::find($designation->role_id)?->delete();
    }

    /**
     * Handle the Designation "restored" event.
     */
    public function restored(Designation $designation): void
    {
        //
    }

    /**
     * Handle the Designation "force deleted" event.
     */
    public function forceDeleted(Designation $designation): void
    {
        //
    }
}

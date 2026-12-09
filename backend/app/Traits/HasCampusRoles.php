<?php

namespace App\Traits;

use App\Models\Campus;

trait HasCampusRoles
{
    /**
     * Get all roles assigned to this user at a specific campus.
     * Relies on Spatie's role scoping via teams or a campus_id pivot column.
     */
    public function getRolesAtCampus(int $campusId)
    {
        return $this->roles()
            ->wherePivot('campus_id', $campusId)
            ->get();
    }
}
<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class PermissionHelper
{
    /**
     * Check if current user has permission at specified campus
     *
     * @param string $permission
     * @param int $campusId - Campus ID must be provided from frontend
     * @return bool
     */
    public static function can(string $permission, int $campusId): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        // Super admin bypass
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }

        return $user->hasPermissionAtCampus($permission, $campusId);
    }

    /**
     * Check if current user has any of the given permissions at specified campus
     *
     * @param array $permissions
     * @param int $campusId - Campus ID must be provided from frontend
     * @return bool
     */
    public static function canAny(array $permissions, int $campusId): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        // Super admin bypass
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }

        return $user->hasAnyPermissionAtCampus($permissions, $campusId);
    }

    /**
     * Check if current user has all of the given permissions at specified campus
     *
     * @param array $permissions
     * @param int $campusId - Campus ID must be provided from frontend
     * @return bool
     */
    public static function canAll(array $permissions, int $campusId): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        // Super admin bypass
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }

        return $user->hasAllPermissionsAtCampus($permissions, $campusId);
    }

    /**
     * Check if current user has role at specified campus
     *
     * @param string $role
     * @param int $campusId - Campus ID must be provided from frontend
     * @return bool
     */
    public static function hasRole(string $role, int $campusId): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        // Super admin bypass
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }

        return $user->hasRoleAtCampus($role, $campusId);
    }

    /**
     * Check if current user has any of the given roles at specified campus
     *
     * @param array $roles
     * @param int $campusId - Campus ID must be provided from frontend
     * @return bool
     */
    public static function hasAnyRole(array $roles, int $campusId): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        // Super admin bypass
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }

        return $user->hasAnyRoleAtCampus($roles, $campusId);
    }

    /**
     * Check if current user has all of the given roles at specified campus
     *
     * @param array $roles
     * @param int $campusId - Campus ID must be provided from frontend
     * @return bool
     */
    public static function hasAllRoles(array $roles, int $campusId): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        // Super admin bypass
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }

        return $user->hasAllRolesAtCampus($roles, $campusId);
    }

    /**
     * Authorize current user for permission at specified campus
     * Throws exception if unauthorized
     *
     * @param string $permission
     * @param int $campusId - Campus ID must be provided from frontend
     * @param string $message
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public static function authorize(string $permission, int $campusId, string $message = 'This action is unauthorized.')
    {
        if (!self::can($permission, $campusId)) {
            abort(403, $message);
        }
    }

    /**
     * Authorize current user for role at specified campus
     * Throws exception if unauthorized
     *
     * @param string $role
     * @param int $campusId - Campus ID must be provided from frontend
     * @param string $message
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public static function authorizeRole(string $role, int $campusId, string $message = 'This action is unauthorized.')
    {
        if (!self::hasRole($role, $campusId)) {
            abort(403, $message);
        }
    }
}


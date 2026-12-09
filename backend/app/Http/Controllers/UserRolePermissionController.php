<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\SyncUserPermissionsRequest;
use App\Http\Requests\SyncUserRolesRequest;
use App\Models\User;
use App\Services\UserRolePermissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class UserRolePermissionController extends Controller
{
    // ============================================
    // LEGACY METHODS (Keep for backward compatibility)
    // ============================================
    
    public function getUserRoles(int $userId)
    {
        log::info('Fetching roles for user ID: ' . $userId);
        $user = User::findOrFail($userId);
        return response()->json([
            'results' => (object)['values' => $user->roles],
            'status' => 'success',
            'code' => 200,
            'message' => 'Roles fetched successfully',
        ]);
    }

    public function syncUserRoles(SyncUserRolesRequest $request)
    {
        $validated = $request->validated();
        $user = User::findOrFail($validated['user_id']);
        $roles = Role::whereIn('id', $validated['role_ids'])->get();
        $user->syncRoles($roles);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        return response()->json([
            'results' => (object)['values' => $user->roles],
            'status' => 'success',
            'code' => 200,
            'message' => 'User roles updated',
        ]);
    }

    public function getUserDirectPermissions(int $userId)
    {
        Log::info('Fetching direct permissions for user ID: ' . $userId);
        $user = User::findOrFail($userId);
        return response()->json([
            'results' => (object)['values' => $user->permissions],
            'status' => 'success',
            'code' => 200,
            'message' => 'Permissions fetched successfully',
        ]);
    }

    public function syncUserDirectPermissions(SyncUserPermissionsRequest $request)
    {
        $validated = $request->validated();
        $user = User::findOrFail($validated['user_id']);
        $permissions = Permission::whereIn('id', $validated['permission_ids'])->get();
        $user->syncPermissions($permissions);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        return response()->json([
            'results' => (object)['values' => $user->permissions],
            'status' => 'success',
            'code' => 200,
            'message' => 'User permissions updated',
        ]);
    }

    public function getMyAbilities(Request $request)
    {
        Log::info('Fetching abilities for user ID: ');
        $user = $request->user();
        $roles = $user->roles->pluck('name');
        $permissions = $user->getAllPermissions()->pluck('name');
        return response()->json([
            'results' => (object)['values' => [
                'roles' => $roles,
                'permissions' => $permissions,
            ]],
            'status' => 'success',
            'code' => 200,
            'message' => 'Abilities fetched successfully',
        ]);
    }

    // ============================================
    // CAMPUS-SCOPED ROLE METHODS
    // ============================================

    /**
     * Get user roles for specific campus
     */
    public function getUserRolesAtCampus(int $userId, int $campusId)
    {
        Log::info('Fetching roles for user ID: ' . $userId . ' at campus ID: ' . $campusId);
        $user = User::findOrFail($userId);
        $roles = $user->getRolesAtCampus($campusId);
        
        return response()->json([
            'results' => (object)['values' => $roles],
            'status' => 'success',
            'code' => 200,
            'message' => 'Roles fetched for campus',
        ]);
    }

    /**
     * Sync user roles for specific campus
     */
    public function syncUserRolesAtCampus(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'campus_id' => 'required|exists:campuses,id',
            'school_id' => 'required|exists:schools,id',
            'role_ids' => 'required|array',
            'role_ids.*' => 'exists:roles,id',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $roles = Role::whereIn('id', $validated['role_ids'])->get();
        
        $user->syncRolesAtCampus($roles, $validated['campus_id'], $validated['school_id']);
        
        return response()->json([
            'results' => (object)['values' => $user->getRolesAtCampus($validated['campus_id'])],
            'status' => 'success',
            'code' => 200,
            'message' => 'User roles updated for campus',
        ]);
    }

    /**
     * Assign single role to user at campus
     */
    public function assignRoleAtCampus(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'campus_id' => 'required|exists:campuses,id',
            'school_id' => 'required|exists:schools,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $role = Role::findOrFail($validated['role_id']);
        
        $user->assignRoleAtCampus($role, $validated['campus_id'], $validated['school_id']);
        
        return response()->json([
            'results' => (object)['values' => $user->getRolesAtCampus($validated['campus_id'])],
            'status' => 'success',
            'code' => 200,
            'message' => 'Role assigned to user at campus',
        ]);
    }

    /**
     * Remove role from user at campus
     */
    public function removeRoleAtCampus(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'campus_id' => 'required|exists:campuses,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $role = Role::findOrFail($validated['role_id']);
        
        $user->removeRoleAtCampus($role, $validated['campus_id']);
        
        return response()->json([
            'results' => (object)['values' => $user->getRolesAtCampus($validated['campus_id'])],
            'status' => 'success',
            'code' => 200,
            'message' => 'Role removed from user at campus',
        ]);
    }

    // ============================================
    // CAMPUS-SCOPED PERMISSION METHODS
    // ============================================

    /**
     * Get direct permissions for user at specific campus
     */
    public function getUserDirectPermissionsAtCampus(int $userId, int $campusId)
    {
        $user = User::findOrFail($userId);
        $granted = $user->getDirectPermissionsAtCampus($campusId, true);
        $revoked = $user->getRevokedPermissionsAtCampus($campusId);
        
        return response()->json([
            'results' => (object)['values' => [
                'granted' => $granted,
                'revoked' => $revoked,
            ]],
            'status' => 'success',
            'code' => 200,
            'message' => 'Direct permissions fetched for campus',
        ]);
    }

    /**
     * Get ALL permissions (role + direct) for user at campus
     */
    public function getUserAllPermissionsAtCampus(int $userId, int $campusId)
    {
        $user = User::findOrFail($userId);
        $permissions = $user->getAllPermissionsAtCampus($campusId);
        
        return response()->json([
            'results' => (object)['values' => $permissions],
            'status' => 'success',
            'code' => 200,
            'message' => 'All permissions fetched for campus',
        ]);
    }

    /**
     * Give extra permission to user at specific campus
     */
    public function givePermissionAtCampus(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'campus_id' => 'required|exists:campuses,id',
            'school_id' => 'required|exists:schools,id',
            'permission_ids' => 'required|array',
            'permission_ids.*' => 'exists:permissions,id',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $permissions = Permission::whereIn('id', $validated['permission_ids'])->get();
        
        foreach ($permissions as $permission) {
            $user->givePermissionAtCampus($permission, $validated['campus_id'], $validated['school_id']);
        }
        
        return response()->json([
            'results' => (object)['values' => $user->getDirectPermissionsAtCampus($validated['campus_id'])],
            'status' => 'success',
            'code' => 200,
            'message' => 'Permissions granted at campus',
        ]);
    }

    /**
     * Revoke permission from user at specific campus (deny even if role grants it)
     */
    public function revokePermissionAtCampus(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'campus_id' => 'required|exists:campuses,id',
            'school_id' => 'required|exists:schools,id',
            'permission_ids' => 'required|array',
            'permission_ids.*' => 'exists:permissions,id',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $permissions = Permission::whereIn('id', $validated['permission_ids'])->get();
        
        foreach ($permissions as $permission) {
            $user->revokePermissionAtCampus($permission, $validated['campus_id'], $validated['school_id']);
        }
        
        return response()->json([
            'results' => (object)['values' => $user->getRevokedPermissionsAtCampus($validated['campus_id'])],
            'status' => 'success',
            'code' => 200,
            'message' => 'Permissions revoked at campus',
        ]);
    }

    /**
     * Remove direct permission override from user at campus
     */
    public function removeDirectPermissionAtCampus(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'campus_id' => 'required|exists:campuses,id',
            'permission_ids' => 'required|array',
            'permission_ids.*' => 'exists:permissions,id',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $permissions = Permission::whereIn('id', $validated['permission_ids'])->get();
        
        foreach ($permissions as $permission) {
            $user->removeDirectPermissionAtCampus($permission, $validated['campus_id']);
        }
        
        return response()->json([
            'results' => (object)['values' => $user->getDirectPermissionsAtCampus($validated['campus_id'])],
            'status' => 'success',
            'code' => 200,
            'message' => 'Direct permission overrides removed at campus',
        ]);
    }

    // ============================================
    // OVERVIEW & UTILITY METHODS
    // ============================================

    /**
     * Get complete overview of user permissions across all campuses
     */
    public function getUserCampusOverview(int $userId)
    {
        $user = User::findOrFail($userId);
        $overview = $user->getCampusRoleOverview();
        
        return response()->json([
            'results' => (object)['values' => $overview],
            'status' => 'success',
            'code' => 200,
            'message' => 'User campus-role overview fetched',
        ]);
    }

    /**
     * Get all campuses where user has roles
     */
    public function getUserCampuses(int $userId)
    {
        $user = User::findOrFail($userId);
        $campuses = $user->getCampusesWithRoles();
        
        return response()->json([
            'results' => (object)['values' => $campuses],
            'status' => 'success',
            'code' => 200,
            'message' => 'User campuses fetched',
        ]);
    }

    /**
     * Get current user's abilities at specified campus
     */
    public function getMyAbilitiesAtCampus(Request $request)
    {
        $validated = $request->validate([
            'campus_id' => 'required|exists:campuses,id',
            'school_id' => 'nullable|exists:schools,id',
        ]);

        $user = $request->user();
        $campusId = $validated['campus_id'];
        $schoolId = $validated['school_id'] ?? null;

        $roles = $user->getRolesAtCampus($campusId)->pluck('name');
        $permissions = $user->getAllPermissionsAtCampus($campusId)->pluck('name');
        
        return response()->json([
            'results' => (object)['values' => [
                'campus_id' => $campusId,
                'school_id' => $schoolId,
                'roles' => $roles,
                'permissions' => $permissions,
            ]],
            'status' => 'success',
            'code' => 200,
            'message' => 'Abilities fetched for campus',
        ]);
    }
}



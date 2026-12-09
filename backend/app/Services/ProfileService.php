<?php
namespace App\Services;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class ProfileService 
{
    public function GetUserMenu($user,int $campusId, $schoolId = null)
    {
        //ensure permissions are checked against the selected campus context
        setPermissionsTeamId($campusId);
    
        try{
            $schoolMenu = config('schoolmenus'); // load from config/schoolmenus.php
            $globalMenu = config('globalmenus'); // load from config/globalmenus.php
            
            // Base menu array
            $menu = [];
            
            // 🔐 SUPERADMIN LOGIC
            if ($user->isSuperAdmin()) {
                // Superadmin without campus selection → Show global menus only
                if (!$campusId) {
                    $menu = $globalMenu;
                } 
                // Superadmin with campus selection → Show both global + school menus
                else {
                    $menu = array_merge($globalMenu, $schoolMenu);
                }
            }
            else {
                // 👥 REGULAR USER LOGIC (Role-based)
                // Regular users MUST have campus selected to see any menu
                if (!$campusId) {
                    return response()->json([
                        'data' => [],
                        'message' => 'Please select a campus to view menu'
                    ]);
                }
                
                // Filter school menus based on user permissions at selected campus
                $menu = FilterMenus($schoolMenu, $user);
                $roles = $user->getRolesAtCampus($campusId)->pluck('name');

                $permissions = $user->getAllPermissions();
                // Log::info("User Roles and Permissions at Campus 2222", [
                //     'permissions' => $permissions
                // ]);

            }
            return [
                'menu' => $menu,
                'abilities'=>[
                    'campus_id' => $campusId,
                    'school_id' => $schoolId || null,
                    'role' => $roles ?? [],
                    'permissions' => $permissions ?? []

                ]
            ];
        }catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
    public function getProfile($userId)
    {
        // Fetch user profile logic here
        return [
            'id' => $userId,
            'name' => 'John Doe',
            'email' => ''
        ];
    }
}
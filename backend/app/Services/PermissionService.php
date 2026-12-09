<?php
namespace App\Services;

use App\Http\Resources\Permission\PermissionResource;
use App\Repositories\Permission\PermissionRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\PermissionRegistrar;

class PermissionService extends BaseService
{
    public function __construct(protected PermissionRepositoryInterface $permissionRepository) {}

    public function create(array $data)
    {
        try {
            $permission = $this->permissionRepository->create($data);
            app(PermissionRegistrar::class)->forgetCachedPermissions();
            return $permission;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetAll($req)
    {
        try {
            return $this->permissionRepository->GetAll($req->all());
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetById(int $id)
    {
        try {
            $permission = $this->permissionRepository->GetById($id);
            if (!$permission) {
                return null;
            }
            return $permission;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function update(array $data)
    {
        try {
            $permission = $this->permissionRepository->update($data);
            if (!$permission) {
                return null;
            }
            app(PermissionRegistrar::class)->forgetCachedPermissions();
            return $permission;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function delete(int $id)
    {
        try {
            $deleted = $this->permissionRepository->delete($id);
            app(PermissionRegistrar::class)->forgetCachedPermissions();
            return $deleted;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Get permissions in tree structure
     * Structure: Module -> All/Create -> View/Update/Delete (as children of All)
     */
    public function getPermissionsTree()
    {
        try {
            $permissions = $this->permissionRepository->getAllPermissions();
            return $this->buildPermissionTree($permissions);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Build permission tree from flat permission list
     * Expected permission format: module.action (e.g., users.all, users.view)
     */
    private function buildPermissionTree($permissions)
    {
        $tree = [];
        $modules = [];

        // Group permissions by module
        foreach ($permissions as $permission) {
            $parts = explode('.', $permission->name);
            
            if (count($parts) < 2) {
                continue; // Skip invalid format
            }

            $module = $parts[0];
            $action = $parts[1];

            if (!isset($modules[$module])) {
                $modules[$module] = [
                    'id' => $permission->id . '_module',
                    'name' => $module,
                    'label' => ucfirst($module),
                    'type' => 'module',
                    'permission_id' => null,
                    'children' => []
                ];
            }

            // Add action to module
            $modules[$module]['children'][] = [
                'id' => $permission->id,
                'name' => $permission->name,
                'label' => ucfirst($action),
                'type' => 'action',
                'action' => $action,
                'permission_id' => $permission->id,
                'children' => []
            ];
        }

        // Now reorganize: make view, update, delete children of "all"
        foreach ($modules as $moduleName => &$module) {
            $reorganized = [];
            $allNode = null;
            $otherNodes = [];

            // Find "all" node and other nodes
            foreach ($module['children'] as $child) {
                if ($child['action'] === 'all') {
                    $allNode = $child;
                } else {
                    $otherNodes[] = $child;
                }
            }

            // If "all" exists, make view/update/delete its children
            if ($allNode) {
                $allChildren = [];
                $topLevelNodes = [];

                foreach ($otherNodes as $node) {
                    // view, update, delete should be children of "all"
                    if (in_array($node['action'], ['view', 'update', 'delete'])) {
                        $allChildren[] = $node;
                    } else {
                        // create and other actions remain at top level
                        $topLevelNodes[] = $node;
                    }
                }

                $allNode['children'] = $allChildren;
                $reorganized[] = $allNode;
                $reorganized = array_merge($reorganized, $topLevelNodes);
            } else {
                // If no "all" node, keep original structure
                $reorganized = $otherNodes;
            }

            $module['children'] = $reorganized;
        }

        // Convert to indexed array
        return array_values($modules);
    }
}



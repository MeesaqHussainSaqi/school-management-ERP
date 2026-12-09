<?php
namespace App\Services;

use App\Http\Resources\Role\RoleResource;
use App\Repositories\Role\RoleRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\PermissionRegistrar;

class RoleService extends BaseService
{
    public function __construct(protected RoleRepositoryInterface $roleRepository) {}

    public function create(array $data)
    {
        try {
            $role = $this->roleRepository->create($data);
            app(PermissionRegistrar::class)->forgetCachedPermissions();
            return $role;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function getAll($req)
    {
        try {
            return $this->roleRepository->GetAll($req->all());
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
    
    public function GetCampusRoles($req)
    {
        try {
            return $this->roleRepository->GetCampusRoles($req->all());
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
            $role = $this->roleRepository->GetById($id);
            if (!$role) {
                return null;
            }
            return $role;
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
            $role = $this->roleRepository->update($data);
            if (!$role) {
                return null;
            }
            app(PermissionRegistrar::class)->forgetCachedPermissions();
            return $role;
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
            $deleted = $this->roleRepository->delete($id);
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

    public function syncPermissions(int $roleId, array $permissionIds)
    {
        try {
            $role = $this->roleRepository->syncPermissions($roleId, $permissionIds);
            app(PermissionRegistrar::class)->forgetCachedPermissions();
            return $role;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}



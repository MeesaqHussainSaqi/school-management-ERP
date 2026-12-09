<?php
namespace App\Repositories\Role;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Spatie\Permission\Models\Role;

interface RoleRepositoryInterface
{
    public function create(array $data);
    public function update(array $data);
    public function delete($id);
    public function getAll(array $data);
    public function GetCampusRoles(array $data);
    public function GetById(int $id);
    public function syncPermissions(int $roleId, array $permissionIds);
}



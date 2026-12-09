<?php
namespace App\Repositories\Permission;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Permission;

interface PermissionRepositoryInterface
{
    public function create(array $data);
    public function update(array $data);
    public function delete($id);
    public function GetAll(array $data);
    public function GetById(int $id);
    public function getAllPermissions();
}



<?php
namespace App\Repositories\Role;

use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class RoleRepository implements RoleRepositoryInterface
{
    protected Builder $query;
    protected Model $model;
    protected $modelName = '';
    protected $baseWith = [];
    protected $orderBy = 'name';
    protected $orderDirection = 'asc';


    public function __construct(Role $model, Request $request)
    {
        $this->model = $model;
        $this->modelName = class_basename($this->model);
        $this->baseWith = [];
    }

    public function create(array $data)
    {
        $payload = [
            'name' => $data['name'],
            'guard_name' => $data['guard_name'] ?? config('permission.defaults.guard') ?? 'api',
        ];
        return Role::create($payload);
    }

    public function update(array $data)
    {
        $id = $data['id'] ?? null;
        if (!$id) {
            return null;
        }
        $role = Role::find($id);
        if (!$role) {
            return null;
        }
        $role->name = $data['name'] ?? $role->name;
        if (isset($data['guard_name'])) {
            $role->guard_name = $data['guard_name'];
        }
        return $role->save() ? $role : null;
    }

    public function delete($id)
    {
        $role = Role::find($id);
        if (!$role) {
            return false;
        }
        return (bool) $role->delete();
    }
    public function getAll($req)
    {
        try{
            $this->query = $this->model->newQuery();

            $search = $req['search'] ?? null;
            if (!empty($search)) {
                $this->query->where('name', 'like', "%{$search}%");
            }

            $campusId = $req['campus_id'] ?? null;
            if (!empty($campusId)) {
                $this->query->where(function ($query) use ($campusId) {
                    $query->whereNull('campus_id')
                        ->orWhere('campus_id', $campusId);
                });
            }else{
                 $this->query->whereNull('campus_id');
            }

            return $this->query->orderBy($this->orderBy, $this->orderDirection)->get();
        } catch (\Throwable $e) {
            throw $e;
        }
    }
    public function GetCampusRoles($req)
    {
        try{
            $search = $req['search'] ?? null;
            $campusId = $req['campus_id'] ?? null;

            $this->query = $this->model->newQuery();

            if (!empty($search)) {
                $this->query->where('name', 'like', "%{$search}%");
            }
            
            if (!empty($campusId)) {
                $this->query->where(function ($query) use ($campusId) {
                    $query->Where('campus_id', $campusId);
                });
            }

            return $this->query->orderBy($this->orderBy, $this->orderDirection)->get();
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function GetById($id)
    {
        return Role::with('permissions')->find($id);
    }

    public function syncPermissions(int $roleId, array $permissionIds)
    {
        $role = Role::findOrFail($roleId);
        $permissions = Permission::whereIn('id', $permissionIds)->get();
        $role->syncPermissions($permissions);
        return $role;
    }
}



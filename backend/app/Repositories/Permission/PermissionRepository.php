<?php
namespace App\Repositories\Permission;

use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Eloquent\Builder;
class PermissionRepository implements PermissionRepositoryInterface
{
    protected Model $model;
    protected $modelName = '';
    protected $baseWith = [];
    protected Builder $query;
    protected $orderBy = 'name';
    protected $orderDirection = 'asc';

    public function __construct(Permission $model, Request $request)
    {
        $this->model = $model;
        $this->modelName = class_basename($this->model);
        $this->baseWith = []; // Spatie models do not have audit relationships here
    }

    public function create(array $data)
    {
        $payload = [
            'name' => $data['name'],
            'guard_name' => $data['guard_name'] ?? config('permission.defaults.guard') ?? 'api',
        ];
        return Permission::create($payload);
    }

    public function update(array $data)
    {
        $id = $data['id'] ?? null;
        if (!$id) {
            return null;
        }
        $permission = Permission::find($id);
        if (!$permission) {
            return null;
        }
        $permission->name = $data['name'] ?? $permission->name;
        if (isset($data['guard_name'])) {
            $permission->guard_name = $data['guard_name'];
        }
        return $permission->save() ? $permission : null;
    }

    public function delete($id)
    {
        $permission = Permission::find($id);
        if (!$permission) {
            return false;
        }
        return (bool) $permission->delete();
    }

    public function GetAll($req)
    {
        // $this->SetPaginationDetails($req);
        $this->query = $this->model->newQuery();

        $search = $req['search'] ?? null;
        if (!empty($search)) {
            $this->query->where('name', 'like', "%{$search}%");
        }
        
        $result = $this->query->orderBy($this->orderBy, $this->orderDirection)->get();
        return $result;
    }

    public function GetById($id)
    {
        return Permission::find($id);
    }

    public function getAllPermissions()
    {
        return Permission::all();
    }
}



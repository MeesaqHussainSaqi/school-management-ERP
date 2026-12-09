<?php
namespace App\Repositories;


use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

abstract class BaseRepository 
{
    protected Model $model;
    protected String $modelName = '';
    protected $whereData = array();
    protected Builder $query;
    protected array $data;
    protected $total=0;
    protected $pageSize = 15;
    protected $page = '';
    protected $orderBy = 'id';
    protected $orderDirection = 'desc';
    protected $pageIndex = '1';
    protected $search = '';
    protected $baseWith = ['createdBy','updatedBy','deletedBy'];

    protected array $searchableColumns = [];
    protected array $searchableRelations = [];
    
    
    public function create(array $data)
    {
        return $this->model->create($data);
    }
    public function update(array $data)
    {
        $id = $data['id'] ?? null;
        if (!$id) {
            return false;
        }
        $result = $this->model::find($id);

        if (!$result) {
            return false;
        }

        if (!$result->update($data)) {
            return false;
        }
        return $result;
    }
    public function delete($id)
    {
       try{
            $result = $this->model::find($id);
            if (!$result) {
                return false;
            }
            if(!$result->delete()){
                return false;
            }
            return true;
        }catch(\Throwable $e){
             throw $e;
        }
    }

    public function findByEmail(string $email)
    {
        // return User::where('email', $email)->first();
    }
    public function GetAll($req)
    {
        try{
            // Get a fresh query instance to avoid stale state
            if (!$this->query) {
                $this->query = $this->model->newQuery();
            }
            
            $paginatedData =  $this->query->with($this->baseWith)->orderBy($this->orderBy, $this->orderDirection)
            ->paginate($this->pageSize, ['*'], 'page', $this->page);
            return [
                'data' => $paginatedData,
                'meta' => [
                    'order_by' => $this->orderBy,
                    'order_direction' => $this->orderDirection,
                ]
            ];
        }catch(\Throwable $e){
             throw $e; 
        }
    }
    public function GetById(int $id)
    {
        try{
            return $this->model->newQuery()->with($this->baseWith)->withTrashed()->find($id);
        }catch(\Throwable $e){
             throw $e; 
        }
    }
    
    public function find($id)
    {
        return $this->model->find($id);
    }
    
    public function findById($id)
    {
        return $this->model->find($id);
    }
    
    public function findOrFail($id)
    {
        return $this->model->findOrFail($id);
    }
    
    public function all()
    {
        return $this->model->all();
    }
    
    public function where($column, $operator = null, $value = null)
    {
        return $this->model->where($column, $operator, $value);
    }
    
    public function first()
    {
        return $this->model->first();
    }
    
    public function getModel()
    {
        return $this->model;
    }
    
    /**
     * Update a record by ID
     */
    public function updateById($id, array $data)
    {
        $data['id'] = $id;
        return $this->update($data);
    }
    
    protected function SetPaginationDetails($data)
    {
        // Support both flat and nested (sort.{order_by,order_direction}) shapes
        $sort = $data['sort'] ?? [];
        $this->orderBy = $sort['key'] ?? $data['key'] ?? $this->orderBy;
        $this->orderDirection = $sort['order'] ?? $data['order'] ?? $this->orderDirection;

        // Support different pagination param names
        $this->pageSize = $data['page_size'] ?? $data['pageSize'] ?? $this->pageSize;
        $this->page = $data['page_index'] ?? $data['pageIndex'] ?? $this->page;

        // Support "query" alias for search
        $this->search = $data['search'] ?? $data['query'] ?? $this->search;
    }
    protected function applySearch(?string $search): void
    {
        if (empty($search) || (empty($this->searchableColumns) && empty($this->searchableRelations))) {
            return;
        }

        $this->query->where(function ($q) use ($search) {
            foreach ($this->searchableColumns as $column) {
                $q->orWhere($column, 'like', "%{$search}%");
            }

            foreach ($this->searchableRelations as $relation => $columns) {
                $q->orWhereHas($relation, function ($rq) use ($columns, $search) {
                    $rq->where(function ($inner) use ($columns, $search) {
                        foreach ($columns as $col) {
                            $inner->orWhere($col, 'like', "%{$search}%");
                        }
                    });
                });
            }
        });
    }
    // protected function applyRelations(array $relations = []): void
    // {
    //     if (empty($relations)) {
    //         return;
    //     }
    //     $this->query->with($relations);
    // }
}
<?php
namespace App\Repositories\Class;

use App\Models\SchoolClass;
use App\Repositories\BaseRepository;
use App\Repositories\Class\ClassRepositoryInterface;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClassRepository extends BaseRepository implements ClassRepositoryInterface
{
    public function __construct(SchoolClass $schoolClass, Request $request)
    {
        $this->model = $schoolClass;
        $this->modelName = class_basename($this->model);
    }

    public function create(array $data)
    {
        try{
            return SchoolClass::create($data);
        }catch(\Throwable $e){
             throw $e;
        }
    }

    public function GetByCampusId($data)
    {
        try{
            $campusId = $data['campus_id'];;
            $search = $data['search'] ?? null;
            $this->query = $this->model->newQuery();
            
            // Eager load sections and audit fields
            $this->query->with(['sections', ...$this->baseWith])->withCount('sections');
            
            // Filter by campus_id
            if (!empty($campusId)) {
                $this->query->where('campus_id', $campusId);
            }
            
            // Apply search filter
            if (!empty($search)) {
                $this->query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('academic_year', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
                });
            }
            
            // Return all results without pagination
            return $this->query->orderBy($this->orderBy, $this->orderDirection)->get();
        }catch(\Throwable $e){
             throw $e; 
        }
    }

    public function GetById($id){
        try{
            return $this->model->newQuery()->with(['sections', ...$this->baseWith])->withTrashed()->find($id);
        }catch(\Throwable $e){
             throw $e; 
        }
    }
    public function update(array $data)
    {
        try{
            return parent::update($data);
        }catch(\Throwable $e){
             throw $e;
        }
    }

    public function delete($id)
    {
        try{
            return parent::delete($id);
        }catch(\Throwable $e){
             throw $e;
        }
    }
}

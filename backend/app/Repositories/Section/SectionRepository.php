<?php
namespace App\Repositories\Section;

use App\Models\Section;
use App\Repositories\BaseRepository;
use App\Repositories\Section\SectionRepositoryInterface;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SectionRepository extends BaseRepository implements SectionRepositoryInterface
{
    public function __construct(Section $section, Request $request)
    {
        $this->model = $section;
        $this->modelName = class_basename($this->model);
    }

    public function create(array $data)
    {
        try{
            return Section::create($data);
        }catch(\Throwable $e){
             throw $e;
        }
    }

    public function GetAll($req)
    {
        try{
            $search = $req['search'] ?? null;
            parent::SetPaginationDetails($req);
            $this->query = $this->model->newQuery();
            
            if (!empty($search)) {
                $this->query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
                });
            }
            
            return parent::GetAll($req);
        }catch(\Throwable $e){
             throw $e; 
        }
    }
    public function getByClassId($classId, array $data = [])
    {
        try{
            $search = $data['search'] ?? null;
            $campusId = $data['campus_id'] ?? null;
            
            $this->query = $this->model->newQuery()->where('class_id', $classId);
            
            // Filter by campus if provided
            if (!empty($campusId)) {
                $this->query->where('campus_id', $campusId);
            }
            
            // Eager load audit fields
            $this->query->with($this->baseWith);
            
            if (!empty($search)) {
                $this->query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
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
            return parent::GetById($id);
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

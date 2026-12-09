<?php
namespace App\Repositories\Campus;

use App\Models\Campus;
use App\Repositories\BaseRepository;
use App\Repositories\Campus\CampusRepositoryInterface;
use Illuminate\Http\Request;
class CampusRepository extends BaseRepository implements CampusRepositoryInterface
{
    public function __construct(Campus $schoolCampus, Request $request)
    {
        $this->model = $schoolCampus;
        $this->modelName = class_basename($this->model);
    }

    public function create(array $data)
    {
        try{
            return Campus::create($data);
        }catch(\Throwable $e){
             throw $e;
        }
    }

    public function GetAll($req)
    {
        try{
            $search = $req['search'] ?? null;
            $schoolId = $req['school_id'] ?? null;
            
            parent::SetPaginationDetails($req);
            
            $this->query = $this->model->newQuery();
            // $this->query->with(['school', ...$this->baseWith]);
            $this->baseWith = array_merge(
                $this->baseWith,
                ['school']
            );

                // $this->orderBy == 'schools.school_name';
                $this->query->leftJoin('schools', 'campuses.school_id', '=', 'schools.id')
                    ->select('campuses.*', 'schools.name as school_name');
                    // ->orderBy('schools.name', $this->orderDirection);
            // Filter by school if provided
            if (!empty($schoolId)) {
                $this->query->where('school_id', $schoolId);
            }
            
            if (!empty($search)) {
                $search = $this->search;
                $this->query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('campus_code', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                });
            }
            
            return parent::GetAll($req);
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

    public function GetBySchoolId($schoolId)
    {
        try{
            return $this->model->where('school_id', $schoolId)->get();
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

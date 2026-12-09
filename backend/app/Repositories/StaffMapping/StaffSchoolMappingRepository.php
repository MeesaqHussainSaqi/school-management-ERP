<?php
namespace App\Repositories\StaffMapping;

use App\Models\StaffSchoolMapping;
use App\Repositories\BaseRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StaffSchoolMappingRepository extends BaseRepository implements StaffSchoolMappingRepositoryInterface
{
    public function __construct(StaffSchoolMapping $model)
    {
        $this->model = $model;
        $this->modelName = class_basename($this->model);
        $this->baseWith = array_merge($this->baseWith, []);
    }
    public function create($data){
        try{
            return $this->model->create($data);
        }catch(\Throwable $e){
             throw $e;
        }
    }
    public function getByUserId(int $userId, ?string $status = 'active')
    {
        $this->query = $this->model->newQuery();
        $this->baseWith = ['school','campus','designation'];
        $this->query = $this->model->where('user_id', $userId);
        if (!empty($status)) {
            $this->query->with($this->baseWith)->where('status', $status);
        }
        return $this->query->get();
    }
    public function getAll($request)
    {
        $status = $request['filters']['status'] ?? '';
        Log::info("status".$status);
        parent::SetPaginationDetails($request);
        $this->query = $this->model->newQuery();
        $this->baseWith = ['user','school','campus','designation'];
        if(!empty($status)){
            $this->query = $this->query->where('status', $status);
        }
        return Parent::GetAll($request);
        // return $this->model->newQuery()->with($this->baseWith)->orderBy('id', 'desc')->get();
    }
    public function getCampusMappingByUserId(int $userId, ?array $filters = [])
    {
        $status = $filters['status'] ?? '';
        $this->query = $this->model->newQuery();
        $this->baseWith = ['school','campus','designation'];
        $this->query = $this->model->with($this->baseWith)->where('user_id', $userId);
        if (!empty($status)) {
            $this->query->where('status', $status);
        }
        return $this->query->get();
    }
    public function getUserCampusMappingByCampusId(int $userId, ?int $campusId)
    {
        $this->query = $this->model->newQuery();
        $this->baseWith = ['school','campus','designation'];
        $this->query = $this->model->with($this->baseWith)->where(['user_id' => $userId, 'campus_id' => $campusId]);
        return $this->query->get();
    }
    public function getBySchoolId(Request $request)
    {
        $schoolId = $request['school_id'];
        $status = $request['filters']['status'] ?? '';
        parent::SetPaginationDetails($request);
        $this->query = $this->model->newQuery();
        $this->baseWith = ['user', 'campus', 'designation'];
        $this->query = $this->query
            ->where('school_id', $schoolId);
        if($status != ''){
            $this->query = $this->query
            ->where('status', $status);
        }
        return parent::GetAll($request);
    }
    public function getByCampusId(Request $request)
    {
        $schoolId = $request['school_id'];
        $campusId = $request['campus_id'];
        $status = $request['filters']['status'] ?? '';

        parent::SetPaginationDetails($request);   
        $this->query = $this->model->newQuery();
        $this->baseWith = ['user', 'campus', 'designation'];
        $this->query =  $this->query
            ->where('school_id', $schoolId)
            ->where('campus_id', $campusId);
        if($status != ''){
            $this->query = $this->query
            ->where('status', $status);
        }
        return parent::GetAll($request);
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



<?php
namespace App\Repositories\User;

use App\Models\User;
use App\Models\StaffSchoolMapping;
use App\Repositories\BaseRepository;
use App\Repositories\StaffMapping\StaffSchoolMappingRepositoryInterface;
use App\Repositories\User\UserRepositoryInterface;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $user, protected StaffSchoolMappingRepositoryInterface $staffMappingRepository)
    {
        $this->model = $user;
        $this->modelName = class_basename($this->model);
        $this->baseWith = array_merge($this->baseWith, []);
    }
    public function create(array $data)
    {
        try{
            $data['password'] = bcrypt($data['password']);
            return $this->model->create($data);
        }catch(\Throwable $e){
             throw $e;
        }
    }
    public function findByEmail(string $email)
    {
        return User::where('personal_email', $email)->first();
    }
    public function GetAll( $data)
    {
        try{
            $search = $data['search'] ?? null;
            $filters = $data['filters'] ?? [];
            $schoolId = $data['school_id'] ?? null;
            $campusId = $data['campus_id'] ?? null;
            $status = $data['filters']['status'] ?? '';
        
            parent::SetPaginationDetails($data);
            $this->query = $this->model->newQuery();
            // $this->baseWith = array_merge($this->baseWith, ['staffMappings.designations', ]);
            
             // Filter by school_id if provided
            if(!empty($campusId)){
                $this->query->whereHas('staffMappings', function ($q) use ($campusId, $schoolId) {
                    $q->where(['campus_id'=> $campusId,'school_id'=>$schoolId]);
                    // ->where('status', 'active');
                });
            }
            $this->query->when($status !== '', function ($query) use ($status) {
                $query->whereHas('staffMappings', function ($q) use ($status) {
                    $q->where('status', $status);
                });
            });
            
            
            // Apply search filters
            if (!empty($search)) {
                $search = $this->search;
                $this->query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                });
            }
            
            // Apply custom filters
            $this->applyFilters($filters);
            
            return parent::GetAll($data);
        }catch(\Throwable $e){
             throw $e; 
        }
        
    }
    protected function applyFilters(array $filters)
    {
        // Filter by status
        if (!empty($filters['status'])) {
            $this->query->where('status', $filters['status']);
        }

        // Filter by is_superadmin
        if (isset($filters['country_id'])) {
            $this->query->where('country_id', (bool)$filters['country_id']);
        }

        // Filter by school_id (via staff mappings)
        if (!empty($filters['school_id'])) {
            $this->query->whereHas('staffMappings', function ($q) use ($filters) {
                $q->where('school_id', $filters['school_id'])
                  ->where('status', 'active');
            });
        }

        // Filter by campus_id (via staff mappings)
        if (!empty($filters['campus_id'])) {
            $this->query->whereHas('staffMappings', function ($q) use ($filters) {
                $q->where('campus_id', $filters['campus_id'])
                  ->where('status', 'active');
            });
        }

        // Filter by designation_id (via staff mappings)
        if (!empty($filters['designation_id'])) {
            $this->query->whereHas('staffMappings', function ($q) use ($filters) {
                $q->where('designation_id', $filters['designation_id'])
                  ->where('status', 'active');
            });
        }

        // Filter by employment_type (via staff mappings)
        if (!empty($filters['employment_type'])) {
            $this->query->whereHas('staffMappings', function ($q) use ($filters) {
                $q->where('employment_type', $filters['employment_type'])
                  ->where('status', 'active');
            });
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

    public function GetBySchoolId(array $data)
    {
            $schoolId = $data['school_id'];
            $status = $data['filters']['status'] ?? 'active';
            $search = $data['search'] ?? null;

            parent::SetPaginationDetails($data);
            
            $this->query = $this->model->newQuery();
            
            // Join with staff_school_mappings to filter by school_id
            $this->query->whereHas('staffMappings', function ($q) use ($schoolId,$status) {
                $q->where('school_id', $schoolId)
                  ->where('status', $status);
            });
            
            // Apply search if provided
            if (!empty($search)) {
                $this->query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }
            
            return parent::GetAll($data);
    }

    public function GetByCampusId(array $data)
    {
        $campusId = $data['campus_id'] ?? throw new Exception("Campus ID is required");
        $search = $data['search'] ?? null;
        $status = $data['filters']['status'] ?? 'active';
        $this->baseWith = array_merge($this->baseWith, ['staffSchoolMapping', 'staffSchoolMapping.designation','staffSchoolMapping.role' => function ($q) use ($campusId) {
            $q->wherePivot('campus_id', $campusId);
        }]);
        parent::SetPaginationDetails($data);
        
        $this->query = $this->model->newQuery();
        
        // Join with staff_school_mappings to filter by campus_id
        $this->query->whereHas('staffSchoolMapping', function ($q) use ($campusId, $status) {
            $q->where('campus_id', $campusId)
                ->where('status', $status);
        });
        
        // Apply search if provided
        if (!empty($search)) {
            $this->query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        return parent::GetAll($data);
    }
}
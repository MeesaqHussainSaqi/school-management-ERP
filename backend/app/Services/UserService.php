<?php

namespace App\Services;

use App\Http\Resources\User\UserResource;
use App\Models\User;
use App\Repositories\StaffMapping\StaffSchoolMappingRepositoryInterface;
use App\Repositories\User\UserRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

use function PHPUnit\Framework\isNumeric;

class UserService extends BaseService
{
    public function __construct(protected UserRepositoryInterface $userRepository, protected StaffSchoolMappingRepositoryInterface $staffMappingRepository) {}
    
    public function create(array $data)
    {
        $role = $data['role'] ?? null;
        $staffMappingData = [
            'school_id' => $data['school_id'],
            'campus_id' => $data['campus_id'],
            'school_email' => $data['school_email'],
            'designation_id' => $data['designation_id'],
            'employment_type' => $data['employment_type'] ?? 'full_time',
            'started_at' => $data['started_at'] ?? now(),
            'status' => 'active',
        ];
        // Remove staff mapping fields from user data
        unset($data['school_email'], $data['designation_id'], $data['employment_type'], $data['started_at'],$data['role']);
        return DB::transaction(function () use ($data, $staffMappingData, $role) {
            $user = $this->userRepository->create($data);
            $staffMappingData['user_id'] = $user->id;
            $staff_mappings = $this->staffMappingRepository->create($staffMappingData);
            //assign role to user
            if($role){
                $user->syncRoles($role);
            }
            //return the user with the campus mapping details
            // $user->staff_mappings = $staff_mappings;
            return $user;
        });
    }
    public function GetAll(array $data)
    {
            return $this->userRepository->GetAll($data);
    }
    public function GetById($id)
    {
        try {
            $user = $this->userRepository->GetById($id);
            if (!$user) {
                return null;
            }
            return $user;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function update(array $data)
    {
        try {
            $user = $this->userRepository->update($data);
            if (!$user) {
                return null;
            }
            return $user;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function delete(array $data)
    {
        try {
            $id = $data['id'];
            return $this->userRepository->delete($id);
        } catch(\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetBySchoolId(array $data)
    {
        return $this->userRepository->GetBySchoolId($data);
    }

    public function GetByCampusId(array $data)
    {
        return $this->userRepository->GetByCampusId($data);
    }
}

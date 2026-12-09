<?php
namespace App\Services;

use App\Http\Resources\StaffMapping\StaffSchoolMappingResource;
use App\Http\Resources\StaffMapping\StaffSchoolGroupedResource;
use App\Repositories\StaffMapping\StaffSchoolMappingRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StaffSchoolMappingService extends BaseService
{
    public function __construct(protected StaffSchoolMappingRepositoryInterface $staffMappingRepository) {}

    public function getByUserId(Request $request)
    {
        try {
            $status = $request->input('status');
            // If user_id is not provided, use the authenticated user's ID
            $userId = $request->input('user_id');
            // Ensure userId is an integer
            $userId = (int) $userId;
            $mappings = $this->staffMappingRepository->getByUserId($userId, $status);

            // Transform using Resources
            return StaffSchoolMappingResource::collection($mappings);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'userId' => $userId ?? 'null'
            ]);
            throw $e;
        }
    }
    // public function create(){
    //     return $this->staffMappingRepository->create();
    // }
    public function getAll(Request $request)
    {
        try {
            return $this->staffMappingRepository->getAll($request);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
    public function getCampusMappingByUserId(int $userId, ?array $filters = [])
    {
        return $this->staffMappingRepository->getCampusMappingByUserId($userId, $filters);
    }
    public function getUserCampusMappingByCampusId(int $userId, ?int $campusId)
    {
        return $this->staffMappingRepository->getUserCampusMappingByCampusId($userId, $campusId);
    }
    
    public function getBySchoolId(Request $request)
    {
        try {
            return $this->staffMappingRepository->getBySchoolId($request);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
    
    public function getByCampusId(Request $request)
    {
        try {
            return $this->staffMappingRepository->getByCampusId($request);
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
            return $this->staffMappingRepository->delete($id);
        } catch(\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}

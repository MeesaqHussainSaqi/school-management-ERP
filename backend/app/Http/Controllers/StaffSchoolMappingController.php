<?php
namespace App\Http\Controllers;

use App\Http\Requests\StaffSchoolMappingRequest;
use App\Http\Resources\StaffMapping\StaffCampusMappingResource;
use App\Http\Resources\StaffMapping\StaffSchoolMappingResource;
use App\Services\StaffSchoolMappingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StaffSchoolMappingController extends Controller
{
    public function __construct(protected StaffSchoolMappingService $service) {}

    public function getByUserId(Request $request)
    {
        try {
            $result = $this->service->getByUserId($request);
            return response()->json($this->SetListResponse($result));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
    
    public function getAll(Request $request)
    {
        try {
            $result = $this->service->getAll($request);
            Log::info(["result" => $result]);
            $data = $result['data'];
            $meta = $result['meta'];

            return response()->json($this->SetGridResponse(StaffSchoolMappingResource::collection($data), $meta));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
    public function getCampusMappingByUserId(Request $request)
    {   
        $userId = $request->route('user_id');
        $filters = $request->route('filters');

        try {
            $result = $this->service->getCampusMappingByUserId($userId, $filters);
            return response()->json($this->SetSingleResponse(StaffCampusMappingResource::collection($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
    
    public function getBySchoolId(Request $request)
    {
        try {
            $result = $this->service->getBySchoolId($request);
            $data = $result['data'];
            $meta = $result['meta'];
            return response()->json($this->SetGridResponse(StaffSchoolMappingResource::collection($data), $meta));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
    
    public function getByCampusId(Request $request)
    {
        try {
            $result = $this->service->getByCampusId($request);
            $data = $result['data'];
            $meta = $result['meta'];
            return response()->json($this->SetGridResponse(StaffSchoolMappingResource::collection($data), $meta));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
    
    public function delete(StaffSchoolMappingRequest $request)
    {
        try {
            $result = $this->service->delete($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse());
            }
            return response()->json($this->SetDeleteResponse());
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}

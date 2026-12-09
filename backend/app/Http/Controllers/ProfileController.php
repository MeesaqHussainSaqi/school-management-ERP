<?php

namespace App\Http\Controllers;

use App\Services\ProfileService;
use App\Services\StaffSchoolMappingService;
use Illuminate\Http\Request;

class ProfileController extends BaseController
{
    public function __construct(protected ProfileService $profileService) {}
    public function getUserMenu(Request $request)
    {   
        // $campusId = null;
        $user = $request->user();
        $campusId = $this->getCampusIdFromToken($request);

        if(!$user->isSuperAdmin() && !$campusId) {
            abort(401, 'Campus context is missing. Please select a campus to proceed.');
        }
        $schoolId = $request->input('school_id') ?? null;
        try {
            $result = $this->profileService->getUserMenu($user, (int)$campusId, $schoolId);
            return  response()->json($result);
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
    public function getStaffCampusMapping(Request $request, StaffSchoolMappingService $staffCampusMappingService)
    {
        try{
            $user = $request->user();
            $campusId = $this->getCampusIdFromToken($request);
            if(!$user->isSuperAdmin() && !$campusId) {
                return response()->json($this->SetSingleResponse($result = []));
            }
            $result = $staffCampusMappingService->getUserCampusMappingByCampusId($user->id, $campusId);
            return response()->json($this->SetSingleResponse($result));
        }catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
    /**
     * Get user profile
     */
    public function getProfile(Request $request)
    {
        try {
            $result = $this->profileService->getProfile($request->user()->id);
            // return response()->json($this->SetItemResponse($result, 'User Profile'));
            return response()->json($this->SetSingleResponse($result));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}
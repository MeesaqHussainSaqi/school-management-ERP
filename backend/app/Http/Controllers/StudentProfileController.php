<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentProfileRequest;
use App\Http\Resources\Student\StudentProfileResource;
use App\Services\StudentProfileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StudentProfileController extends Controller
{
    public function __construct(protected StudentProfileService $studentProfileService) {}

    public function create(StudentProfileRequest $request)
    {
        return response()->json($this->studentProfileService->create($request->validated()));
    }

    public function GetByCampusId(StudentProfileRequest $request)
    {
        try{
            $result = $this->studentProfileService->GetByCampusId($request->validated());
            return response()->json($this->SetGridResponse(StudentProfileResource::collection($result['data']), $result['data']));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }

    }

    public function GetById(StudentProfileRequest $request)
    {   
        // try{
            $validated = $request->validated();
            $relations = $request->relations();
            $student = $this->studentProfileService->GetById($validated['id'], $relations);
            if (!$student) {
                return response()->json($this->SetNotFoundResponse());
            }
            return response()->json($this->SetSingleResponse(new StudentProfileResource($student)));
        // } catch (\Throwable $e) {
        //     return response()->json($this->SetServerErrorResponse());
        // }
    }

    public function update(StudentProfileRequest $request)
    {
        return response()->json($this->studentProfileService->update($request->validated()));
    }

    public function delete(StudentProfileRequest $request)
    {
        return response()->json($this->studentProfileService->delete($request->validated()));
    }

    public function GetAcademicHistory(StudentProfileRequest $request)
    {
        return response()->json($this->studentProfileService->GetAcademicHistory($request->validated()));
    }

    public function GetEnrollmentHistory(StudentProfileRequest $request)
    {
        return response()->json($this->studentProfileService->GetEnrollmentHistory($request->validated()));
    }

    public function SearchByName(Request $request)
    {
        return response()->json($this->studentProfileService->SearchByName($request->all()));
    }

    public function GetByUniqueId(Request $request)
    {
        return response()->json($this->studentProfileService->GetByUniqueId($request->all()));
    }
    
}

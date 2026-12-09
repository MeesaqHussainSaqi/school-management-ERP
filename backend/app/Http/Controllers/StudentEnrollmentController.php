<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentEnrollmentRequest;
use App\Services\StudentEnrollmentService;
use Illuminate\Http\Request;

class StudentEnrollmentController extends Controller
{
    public function __construct(protected StudentEnrollmentService $enrollmentService) {}

    public function create(StudentEnrollmentRequest $request)
    {
        return response()->json($this->enrollmentService->create($request->validated()));
    }

    public function GetBySchoolId(StudentEnrollmentRequest $request)
    {
        return response()->json($this->enrollmentService->GetBySchoolId($request->all()));
    }

    public function GetByCampusId(StudentEnrollmentRequest $request)
    {
        return response()->json($this->enrollmentService->GetByCampusId($request->all()));
    }

    public function GetByClassId(StudentEnrollmentRequest $request)
    {
        return response()->json($this->enrollmentService->GetByClassId($request->all()));
    }

    public function GetBySectionId(StudentEnrollmentRequest $request)
    {
        return response()->json($this->enrollmentService->GetBySectionId($request->all()));
    }

    public function GetById(StudentEnrollmentRequest $request)
    {
        // try {
            $validated = $request->validated();
            $result = $this->enrollmentService->GetById($validated['id']);

            if (!$result) {
                return response()->json($this->SetNotFoundResponse());
            }
            return response()->json($result);
        // } catch (\Throwable $e) {
        //     return response()->json($this->SetServerErrorResponse());
        // }
        // $validated = $request->validated();
        // return response()->json($this->enrollmentService->GetById($validated['id']));
    }

    public function update(StudentEnrollmentRequest $request)
    {
        return response()->json($this->enrollmentService->update($request->validated()));
    }

    public function EndEnrollment(StudentEnrollmentRequest $request)
    {
        return response()->json($this->enrollmentService->EndEnrollment($request->validated()));
    }

    public function GetSectionCapacity(Request $request)
    {
        return response()->json($this->enrollmentService->GetSectionCapacity($request->all()));
    }

    public function GetByAdmissionNumber(Request $request)
    {
        return response()->json($this->enrollmentService->GetByAdmissionNumber($request->all()));
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CampusRequest;
use App\Http\Resources\Campus\CampusResource;
use App\Services\CampusService;
use Illuminate\Http\Request;

class CampusController extends Controller
{
    public function __construct(protected CampusService $campusService) {}

    public function create(CampusRequest $request)
    {
        try {
            $result = $this->campusService->create($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedCreateResponse());
            }
            return response()->json($this->SetCreateResponse(new CampusResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetAll(Request $req)
    {
        try {
            $result = $this->campusService->GetAll($req);
            $campuses = $result['data'];
            $meta = $result['meta'];
            return response()->json($this->SetGridResponse(CampusResource::collection($campuses), $meta));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetById(CampusRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->campusService->GetById($validated['id']);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse());
            }
            return response()->json($this->SetSingleResponse(new CampusResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetBySchoolId(Request $req)
    {
        try {
            $result = $this->campusService->GetBySchoolId($req);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse());
            }
            return response()->json($this->SetListResponse(CampusResource::collection($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function update(CampusRequest $request)
    {
        try {
            $result = $this->campusService->update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse());
            }
            return response()->json($this->SetUpdateResponse(new CampusResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function delete(CampusRequest $request)
    {
        try {
            $result = $this->campusService->delete($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse());
            }
            return response()->json($this->SetDeleteResponse());
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}

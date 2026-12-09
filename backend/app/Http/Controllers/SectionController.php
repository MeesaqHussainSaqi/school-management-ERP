<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\SectionRequest;
use App\Http\Resources\Section\SectionResource;
use App\Services\SectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SectionController extends Controller
{
    public function __construct(protected SectionService $sectionService) {}

    public function create(SectionRequest $request)
    {
        try {
            $result = $this->sectionService->create($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedCreateResponse());
            }
            return response()->json($this->SetCreateResponse(new SectionResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetAll(Request $req)
    {
        try {
            $result = $this->sectionService->GetAll($req);
            $sections = $result['data'];
            $meta = $result['meta'];
            return response()->json($this->SetGridResponse(SectionResource::collection($sections), $meta));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetById(SectionRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->sectionService->GetById($validated['id']);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse());
            }
            return response()->json($this->SetSingleResponse(new SectionResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function getByClassId(SectionRequest $request)
    {
        try {
            Log::info("getByClassIdgetByClassIdgetByClassIdgetByClassId");
            $result = $this->sectionService->getByClassId($request);
            return response()->json($this->SetListResponse(SectionResource::collection($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function update(SectionRequest $request)
    {
        try {
            $result = $this->sectionService->update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse());
            }
            return response()->json($this->SetUpdateResponse(new SectionResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function delete(SectionRequest $request)
    {
        try {
            $result = $this->sectionService->delete($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse());
            }
            return response()->json($this->SetDeleteResponse());
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}

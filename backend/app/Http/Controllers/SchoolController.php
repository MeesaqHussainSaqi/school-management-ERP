<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\SchoolRequest;
use App\Http\Resources\School\SchoolResource;
use App\Services\SchoolService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SchoolController extends Controller
{
    public function __construct(protected SchoolService $schoolService) {}

    public function create(SchoolRequest $request)
    {
        try {
            $result = $this->schoolService->create($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedCreateResponse());
            }
            return response()->json($this->SetCreateResponse(new SchoolResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetAll(SchoolRequest $request)
    {
        try {
            Log::info('Inside SchoolController@GetAll', ['request' => $request->all()]);
            $result = $this->schoolService->GetAll($request->validated());
            $schools = $result['data'];
            $meta = $result['meta'];
            return response()->json($this->SetGridResponse(SchoolResource::collection($schools), $meta));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetById(SchoolRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->schoolService->GetById($validated['id']);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse());
            }
            return response()->json($this->SetSingleResponse(new SchoolResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function update(SchoolRequest $request)
    {
        try {
            $result = $this->schoolService->update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse());
            }
            return response()->json($this->SetUpdateResponse(new SchoolResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function delete(SchoolRequest $request)
    {
        try {
            $result = $this->schoolService->delete($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse());
            }
            return response()->json($this->SetDeleteResponse());
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}


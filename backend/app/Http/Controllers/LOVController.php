<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\LovRequest;
use App\Http\Resources\LOV\LOVResource;
use App\Services\LOVService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LOVController extends Controller
{
    public function __construct(protected LOVService $lovService) {}
    

    public function create(LovRequest $request)
    {
        try {
            $result = $this->lovService->create($request->validated());
            if (!$result) {
                return response()->json($this->SetNotFoundResponse());
            }
            return response()->json($this->SetCreateResponse(new LOVResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
    
    public function Update(LovRequest $request)
    {
        try {
            $result = $this->lovService->Update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse());
            }
            return response()->json($this->SetUpdateResponse(new LOVResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
    
    public function GetByModel()
    {
        try {
            $result = $this->lovService->GetByModel();
            return response()->json($this->SetGridResponse(LOVResource::collection($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
    
    public function GetAll(Request $request)
    {
        try {
            $result = $this->lovService->GetAll($request);
            return response()->json($this->SetListResponse($result));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function Delete($model, $id)
    {
        try {
            $result = $this->lovService->delete($id);
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse());
            }
            return response()->json($this->SetDeleteResponse());
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}

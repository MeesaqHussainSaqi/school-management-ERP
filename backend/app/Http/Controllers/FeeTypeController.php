<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeeTypeRequest;
use App\Http\Resources\FeeType\FeeTypeResource;
use App\Services\FeeTypeService;

class FeeTypeController extends Controller
{
    public function __construct(protected FeeTypeService $feeTypeService) {}

    public function create(FeeTypeRequest $request)
    {
        // try {
            $result = $this->feeTypeService->create($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedCreateResponse('Fee Type'));
            }
            return response()->json($this->SetCreateResponse(new FeeTypeResource($result), 'Fee Type'));
        // } catch (\Throwable $e) {
        //     return response()->json($this->SetServerErrorResponse());
        // }
    }

    public function GetByCampusId(FeeTypeRequest $request)
    {
        try {
            $result = $this->feeTypeService->GetByCampusId($request);
            return response()->json($this->SetGridResponse(
                FeeTypeResource::collection($result['data']),
                $result['meta'],
                'Fee Types'
            ));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetById(FeeTypeRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->feeTypeService->GetById($validated['id']);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse('Fee Type'));
            }
            return response()->json($this->SetSingleResponse(new FeeTypeResource($result), 'Fee Type'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function update(FeeTypeRequest $request)
    {
        try {
            $result = $this->feeTypeService->update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse('Fee Type'));
            }
            return response()->json($this->SetUpdateResponse(new FeeTypeResource($result), 'Fee Type'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function delete(FeeTypeRequest $request)
    {
        try {
            $result = $this->feeTypeService->delete($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse('Fee Type'));
            }
            return response()->json($this->SetDeleteResponse('Fee Type'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}


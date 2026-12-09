<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeeStructureItemsRequest;
use App\Http\Resources\FeeStructure\FeeStructureItemResource;
use App\Services\FeeStructureItemsService;
use Illuminate\Support\Facades\Log;

class FeeStructureItemsController extends Controller
{
    public function __construct(protected FeeStructureItemsService $feeStructureItemsService) {}

    public function create(FeeStructureItemsRequest $request)
    {
        // try {
            Log::info("Creating Fee Structure with data in Controller",  ['data' => $request]);

            $result = $this->feeStructureItemsService->create($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedCreateResponse('Fee Structure'));
            }
            return response()->json($this->SetCreateResponse(new FeeStructureItemResource($result), 'Fee Structure'));
        // } catch (\Throwable $e) {
        //     return response()->json($this->SetServerErrorResponse());
        // }
    }

    public function GetById(FeeStructureItemsRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->feeStructureItemsService->GetById($validated['id']);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse('Fee Structure'));
            }
            return response()->json($this->SetSingleResponse(new FeeStructureItemResource($result), 'Fee Structure'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function update(FeeStructureItemsRequest $request)
    {
        try {
            $result = $this->feeStructureItemsService->update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse('Fee Structure'));
            }
            return response()->json($this->SetUpdateResponse(new FeeStructureItemResource($result), 'Fee Structure'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function delete(FeeStructureItemsRequest $request)
    {
        try {
            $result = $this->feeStructureItemsService->delete($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse('Fee Structure'));
            }
            return response()->json($this->SetDeleteResponse('Fee Structure'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
    public function GetByStructureId(FeeStructureItemsRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->feeStructureItemsService->GetByStructureId($validated['id']);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse('Fee Structure Item'));
            }
            // return response()->json($this->SetSingleResponse(new ($result), 'Fee Structure Item'));
            return response()->json($this->SetListResponse(FeeStructureItemResource::collection($result),'Fee Structure Items'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}


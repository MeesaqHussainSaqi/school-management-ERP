<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeeStructureRequest;
use App\Http\Resources\FeeStructure\FeeStructureResource;
use App\Http\Resources\FeeStructure\FeeStructureItemResource;
use App\Services\FeeStructureService;
use Illuminate\Support\Facades\Log;

class FeeStructureController extends Controller
{
    public function __construct(protected FeeStructureService $feeStructureService) {}

    public function create(FeeStructureRequest $request)
    {
        try {
            $result = $this->feeStructureService->create($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedCreateResponse('Fee Structure'));
            }
            return response()->json($this->SetCreateResponse(new FeeStructureResource($result), 'Fee Structure'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetByCampusId(FeeStructureRequest $request)
    {
        try {
            $result = $this->feeStructureService->GetByCampusId($request->all());
            return response()->json($this->SetListResponse(FeeStructureResource::collection($result),'Fee Structures'));
        } catch (\Throwable $e) {
             return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetByClassId(FeeStructureRequest $request)
    {
        try {
            $result = $this->feeStructureService->GetByClassId($request);
            return response()->json($this->SetListResponse(
                FeeStructureResource::collection($result),
                'Fee Structures'
            ));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetById(FeeStructureRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->feeStructureService->GetById($validated['id']);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse('Fee Structure'));
            }
            return response()->json($this->SetSingleResponse(new FeeStructureResource($result), 'Fee Structure'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function update(FeeStructureRequest $request)
    {
        try {
            $result = $this->feeStructureService->update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse('Fee Structure'));
            }
            return response()->json($this->SetUpdateResponse(new FeeStructureResource($result), 'Fee Structure'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function delete(FeeStructureRequest $request)
    {
        try {
            $result = $this->feeStructureService->delete($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse('Fee Structure'));
            }
            return response()->json($this->SetDeleteResponse('Fee Structure'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function clone(FeeStructureRequest $request)
    {
        try {
            $validated = $request->validated();
            $sourceId = $validated['source_id'];
            unset($validated['source_id']);
            
            $result = $this->feeStructureService->cloneStructure($sourceId, $validated);
            if (!$result) {
                return response()->json($this->SetFailedCreateResponse('Fee Structure'));
            }
            return response()->json($this->SetCreateResponse(new FeeStructureResource($result), 'Fee Structure'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    // Item management methods
    public function addItem(FeeStructureRequest $request)
    {
        try {
            $result = $this->feeStructureService->addItem($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedCreateResponse('Fee Structure Item'));
            }
            return response()->json($this->SetCreateResponse(new FeeStructureItemResource($result), 'Fee Structure Item'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function updateItem(FeeStructureRequest $request)
    {
        try {
            $result = $this->feeStructureService->updateItem($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse('Fee Structure Item'));
            }
            return response()->json($this->SetUpdateResponse(new FeeStructureItemResource($result), 'Fee Structure Item'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function deleteItem(FeeStructureRequest $request)
    {
        try {
            $result = $this->feeStructureService->deleteItem($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse('Fee Structure Item'));
            }
            return response()->json($this->SetDeleteResponse('Fee Structure Item'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetItemById(FeeStructureRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->feeStructureService->GetItemById($validated['id']);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse('Fee Structure Item'));
            }
            return response()->json($this->SetSingleResponse(new FeeStructureItemResource($result), 'Fee Structure Item'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}


<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeeDiscountRequest;
use App\Http\Resources\FeeDiscount\FeeDiscountResource;
use App\Services\FeeDiscountService;

class FeeDiscountController extends Controller
{
    public function __construct(protected FeeDiscountService $feeDiscountService) {}

    public function create(FeeDiscountRequest $request)
    {
        try {
            $result = $this->feeDiscountService->create($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedCreateResponse('Fee Discount'));
            }
            return response()->json($this->SetCreateResponse(new FeeDiscountResource($result), 'Fee Discount'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetBySchoolId(FeeDiscountRequest $request)
    {
        try {
            $result = $this->feeDiscountService->GetBySchoolId($request->validated());
            return response()->json($this->SetListResponse(
                FeeDiscountResource::collection($result),
                'Fee Discounts'
            ));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetById(FeeDiscountRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->feeDiscountService->GetById($validated['id']);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse('Fee Discount'));
            }
            return response()->json($this->SetSingleResponse(new FeeDiscountResource($result), 'Fee Discount'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function update(FeeDiscountRequest $request)
    {
        try {
            $result = $this->feeDiscountService->update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse('Fee Discount'));
            }
            return response()->json($this->SetUpdateResponse(new FeeDiscountResource($result), 'Fee Discount'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function delete(FeeDiscountRequest $request)
    {
        try {
            $result = $this->feeDiscountService->delete($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse('Fee Discount'));
            }
            return response()->json($this->SetDeleteResponse('Fee Discount'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetValidDiscounts(FeeDiscountRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->feeDiscountService->GetValidDiscounts(
                $validated['school_id'],
                $validated['campus_id'] ?? null,
                $validated['fee_type_id'] ?? null,
            );
            return response()->json($this->SetListResponse(
                FeeDiscountResource::collection($result),
                'Fee Discounts'
            ));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function calculate(FeeDiscountRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->feeDiscountService->calculate(
                $validated['id'],
                $validated['fee_type_id'],
                (float) $validated['fee_amount'],
            );

            if (! $result) {
                return response()->json($this->SetNotFoundResponse('Valid applicable fee discount'));
            }

            return response()->json($this->SetSingleResponse((object) $result, 'Fee Discount Calculation'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}


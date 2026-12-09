<?php

namespace App\Http\Controllers;

use App\Exceptions\Fee\FeeInvoiceAlreadyExistsException;
use App\Exceptions\Fee\NoActiveFeeStructureException;
use App\Exceptions\Fee\NoDueFeeItemsException;
use App\Http\Requests\FeeInvoiceRequest;
use App\Http\Resources\FeeInvoice\FeeInvoiceResource;
use App\Services\FeeInvoiceService;
use Illuminate\Support\Facades\Log;

class FeeInvoiceController extends Controller
{
    public function __construct(protected FeeInvoiceService $feeInvoiceService) {}

    public function generateSingle(FeeInvoiceRequest $request)
    {
        try {
            $validated = $request->validated();

            $invoice = $this->feeInvoiceService->generateSingle(
                $validated['student_enrollment_id'],
                $validated['billing_month'],
                $request->user()?->id
            );

            return response()->json($this->SetCreateResponse(new FeeInvoiceResource($invoice)));
        } catch (FeeInvoiceAlreadyExistsException | NoActiveFeeStructureException | NoDueFeeItemsException $e) {
            // Expected business-rule rejections, not server errors.
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function generateBulk(FeeInvoiceRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->feeInvoiceService->generateBulk($validated);
            // return response()->json([
            //     'status' => true,
            //     'data' => $result,
            // ]);
            return response()->json($result, match ($result['status']) {
            'success' => 200,
            'partial' => 207,
            'failed' => 422,
        });
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetByCampusId(FeeInvoiceRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->feeInvoiceService->getByCampusId($validated);
            // return response()->json($this->SetListResponse(FeeInvoiceResource::collection($result)));
            return response()->json($this->SetGridResponse(FeeInvoiceResource::collection($result['data']),$result['meta']));
            // $this->SetGridResponse(CampusResource::collection($campuses), $meta)
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetById(FeeInvoiceRequest $request)
    {
        try {
            $validated = $request->validated();

            $result = $this->feeInvoiceService->getById($validated['id']);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse());
            }
            return response()->json($this->SetSingleResponse(new FeeInvoiceResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}
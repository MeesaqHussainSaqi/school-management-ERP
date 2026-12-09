<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\HolidayRequest;
use App\Http\Resources\Holiday\HolidayResource;
use App\Services\HolidayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HolidayController extends Controller
{
    public function __construct(protected HolidayService $holidayService) {}

    public function create(HolidayRequest $request)
    {
        try {
            $result = $this->holidayService->create($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedCreateResponse());
            }
            return response()->json($this->SetCreateResponse(new HolidayResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetAll(Request $req)
    {
        try {
            $result = $this->holidayService->GetAll($req);
            $holidays = $result['data'];
            $meta = $result['meta'];
            return response()->json($this->SetGridResponse(HolidayResource::collection($holidays), $meta));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetById(HolidayRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->holidayService->GetById($validated['id']);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse());
            }
            return response()->json($this->SetSingleResponse(new HolidayResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function update(HolidayRequest $request)
    {
        try {
            $result = $this->holidayService->update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse());
            }
            return response()->json($this->SetUpdateResponse(new HolidayResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function delete(HolidayRequest $request)
    {
        try {
            $result = $this->holidayService->delete($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse());
            }
            return response()->json($this->SetDeleteResponse());
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function getByDateRange(Request $request)
    {
        try {
            $validated = $request->validate([
                'campus_id' => 'required|integer|exists:campuses,id',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);

            $result = $this->holidayService->getHolidaysByDateRange(
                $validated['campus_id'],
                $validated['start_date'],
                $validated['end_date']
            );
            
            return response()->json($this->SetListResponse(HolidayResource::collection($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}

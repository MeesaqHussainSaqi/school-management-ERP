<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\AcademicYearRequest;
use App\Http\Requests\AcademicYear\StoreAcademicYearRequest;
use App\Http\Resources\AcademicYear\AcademicYearResource;
use App\Services\AcademicYearService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class AcademicYearController extends Controller
{
    public function __construct(
        protected AcademicYearService $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        $campusId = $request->integer('campus_id');

        $academicYears = $this->service->listForCampus($campusId);

        return response()->json([
            'results' => ['values' => AcademicYearResource::collection($academicYears)],
        ]);
    }

    public function current(Request $request): JsonResponse
    {
        $campusId = $request->integer('campus_id');

        $academicYear = $this->service->getCurrent($campusId);

        if (! $academicYear) {
            return response()->json(['message' => 'No current academic year set for this campus.'], 404);
        }

        return response()->json(['data' => new AcademicYearResource($academicYear)]);
    }

    public function store(AcademicYearRequest $request): JsonResponse
    {
        Log::info(['Storing academic year with data: ' => $request->validated()]);
        try {
            $academicYear = $this->service->create($request->validated());
            return response()->json(['data' => new AcademicYearResource($academicYear)], 201);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function update(AcademicYearRequest $request, int $id): JsonResponse
    {
        try {
            $academicYear = $this->service->update($id, $request->validated());
            return response()->json(['data' => new AcademicYearResource($academicYear)]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->delete($id);
            return response()->json(['message' => 'Academic year deleted.']);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function setCurrent(AcademicYearRequest $request, int $id): JsonResponse
    {
        try {
            $academicYear = $this->service->setCurrent($request->integer('campus_id'), $id);
            return response()->json(['data' => new AcademicYearResource($academicYear)]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
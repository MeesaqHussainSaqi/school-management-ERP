<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClassRequest;
use App\Http\Resources\Class\ClassResource;
use App\Services\ClassService;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function __construct(protected ClassService $classService) {}

    public function create(ClassRequest $request)
    {
        try {
            $result = $this->classService->create($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedCreateResponse());
            }
            return response()->json($this->SetCreateResponse(new ClassResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetByCampusId(ClassRequest $request)
    {
        try {
            $result = $this->classService->GetByCampusId($request);
            return response()->json($this->SetListResponse(ClassResource::collection($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetById(ClassRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->classService->GetById($validated['id']);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse());
            }
            return response()->json($this->SetSingleResponse(new ClassResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function update(ClassRequest $request)
    {
        try {
            $result = $this->classService->update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse());
            }
            return response()->json($this->SetUpdateResponse(new ClassResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function delete(ClassRequest $request)
    {
        try {
            $result = $this->classService->delete($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse());
            }
            return response()->json($this->SetDeleteResponse());
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}

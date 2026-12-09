<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubjectRequest;
use App\Services\SubjectService;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function __construct(protected SubjectService $subjectService) {}

    public function create(SubjectRequest $request)
    {
        try {
            $result = $this->subjectService->create($request->validated());
            return response()->json($this->SetCreateResponse($result));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetAll(Request $request)
    {
        try {
            $result = $this->subjectService->GetAll($request->all());
            return response()->json($this->SetGridResponse($result, [
                'order_by' => $this->orderBy ?? 'id',
                'order_direction' => $this->orderDirection ?? 'desc',
            ]));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetByCampus(Request $request)
    {
        try {
            $result = $this->subjectService->GetByCampus($request->all());
            return response()->json($this->SetListResponse($result));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetById(Request $request)
    {
        try {
            $result = $this->subjectService->GetById($request->input('id'));
            if (!$result) {
                return response()->json($this->SetNotFoundResponse());
            }
            return response()->json($this->SetSingleResponse($result));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function update(SubjectRequest $request)
    {
        try {
            $result = $this->subjectService->update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse());
            }
            return response()->json($this->SetUpdateResponse($result));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function delete(Request $request)
    {
        try {
            $result = $this->subjectService->delete($request->input('id'));
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse());
            }
            return response()->json($this->SetDeleteResponse());
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}

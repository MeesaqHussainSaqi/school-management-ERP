<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentTransferRequest;
use App\Services\StudentTransferService;
use Illuminate\Http\Request;

class StudentTransferController extends Controller
{
    public function __construct(protected StudentTransferService $transferService) {}

    public function create(StudentTransferRequest $request)
    {
        return response()->json($this->transferService->create($request->validated()));
    }

    public function ApproveTransfer(Request $request)
    {
        return response()->json($this->transferService->ApproveTransfer($request->all()));
    }

    public function CompleteTransfer(Request $request)
    {
        return response()->json($this->transferService->CompleteTransfer($request->all()));
    }

    public function UpdateClearances(Request $request)
    {
        return response()->json($this->transferService->UpdateClearances($request->all()));
    }

    public function CancelTransfer(Request $request)
    {
        return response()->json($this->transferService->CancelTransfer($request->all()));
    }

    public function GetById(Request $request)
    {
        return response()->json($this->transferService->GetById($request->input('id')));
    }

    public function GetByStudentId(Request $request)
    {
        return response()->json($this->transferService->GetByStudentId($request->all()));
    }
}






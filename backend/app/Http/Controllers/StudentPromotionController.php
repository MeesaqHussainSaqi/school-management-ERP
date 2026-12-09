<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentPromotionRequest;
use App\Services\StudentPromotionService;
use Illuminate\Http\Request;

class StudentPromotionController extends Controller
{
    public function __construct(protected StudentPromotionService $promotionService) {}

    public function create(StudentPromotionRequest $request)
    {
        return response()->json($this->promotionService->create($request->validated()));
    }

    public function ApprovePromotion(Request $request)
    {
        return response()->json($this->promotionService->ApprovePromotion($request->all()));
    }

    public function RejectPromotion(Request $request)
    {
        return response()->json($this->promotionService->RejectPromotion($request->all()));
    }

    public function BulkPromote(StudentPromotionRequest $request)
    {
        return response()->json($this->promotionService->BulkPromote($request->validated()));
    }

    public function GetById(Request $request)
    {
        return response()->json($this->promotionService->GetById($request->input('id')));
    }

    public function GetByAcademicYear(Request $request)
    {
        return response()->json($this->promotionService->GetByAcademicYear($request->all()));
    }
}

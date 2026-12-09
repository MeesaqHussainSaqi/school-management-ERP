<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models;
use App\Services\OtherLOVService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OtherLOVController extends Controller
{
    public function __construct(protected OtherLOVService $otherLovService) {}
    public function GetByModel(Request $request)
    {
        try {
            $result = $this->otherLovService->GetByModel();
            $routeModel = $request->route('model');
            if (!$result) {
                return response()->json($this->SetNotFoundResponse(Str::plural($routeModel)));
            }
            return response()->json($this->SetListResponse($result));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}

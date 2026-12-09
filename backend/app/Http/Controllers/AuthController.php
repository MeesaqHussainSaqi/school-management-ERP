<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}

    public function login(LoginRequest $request)
    {
        // return "login";
        return response()->json($this->authService->login($request->validated()));
    }
    public function regenrateToken(Request $request)
    {
        $campusId = $request->input('campus_id');
        $result = $this->authService->regenrateToken($campusId);
        return response()->json($result, $result['code']);
    }
    public function logout()
    {
        return response()->json($this->authService->logout());
    }
}


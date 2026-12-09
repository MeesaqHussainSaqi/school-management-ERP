<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Http\Resources\User\UserResource;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserController extends BaseController
{
    public function __construct(protected UserService $userService) {}
    public function create(UserRequest $request)
    {
        try {
            $result = $this->userService->create($request->validated());
            return  response()->json($this->SetCreateResponse(new UserResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
        // return response()->json($this->userService->create($request->validated()));
    }
    public function GetAll(UserRequest $request)
    {
        $data = $request->validated();
        try {
            $result = $this->userService->GetAll($data);
            $users = $result['data'];
            $meta = $result['meta'];
            return response()->json($this->SetGridResponse(UserResource::collection($users),$meta));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
    public function GetById(UserRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->userService->GetById($validated['id']);
            return response()->json($this->SetSingleResponse(new UserResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function update(UserRequest $request)
    {
        try {
            $result = $this->userService->update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse());
            }
            return response()->json($this->SetUpdateResponse(new UserResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function delete(UserRequest $request)
    {
        try {
            $result = $this->userService->delete($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse());
            }
            return response()->json($this->SetDeleteResponse());
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetBySchoolId(UserRequest $request)
    {
        $data = $request->validated();
        try {
            $result = $this->userService->GetBySchoolId($data);
            $users = $result['data'];
            $meta = $result['meta'];
            return response()->json($this->SetGridResponse(UserResource::collection($users), $meta));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetByCampusId(UserRequest $request)
    {
        $data = $request->validated();
        // try {
            $result = $this->userService->GetByCampusId($data);
            $users = $result['data'];
            $meta = $result['meta'];
            return response()->json($this->SetGridResponse(UserResource::collection($users), $meta));
        // } catch (\Throwable $e) {
        //     return response()->json($this->SetServerErrorResponse());
        // }
    }
    
    // public function GetCampusMappingByUserId(Request $request)
    // {
    //     try {
    //         $result = $this->userService->GetCampusMappingByUserId($request);
    //         return response()->json($this->SetSingleResponse($result));
    //     } catch (\Throwable $e) {
    //         return response()->json($this->SetServerErrorResponse());
    //     }
    // }
}


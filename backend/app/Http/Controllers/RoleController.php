<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use App\Http\Requests\SyncRolePermissionsRequest;
use App\Http\Resources\Role\RoleResource;
use App\Services\RoleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RoleController extends Controller
{
    public function __construct(protected RoleService $roleService) {}

    public function create(RoleRequest $request)
    {
        try {
            $result = $this->roleService->create($request->validated());
            return response()->json($this->SetCreateResponse(new RoleResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function getAll(Request $req)
    {
        $campusId = $req['campus_id'] ?? null;
        $filters = $req['filters'] ?? [];
        try {
            $result = $this->roleService->getAll($req);
            return response()->json($this->SetListResponse(RoleResource::collection($result),'Roles'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
    public function GetCampusRoles(Request $req)
    {
        try {
            $result = $this->roleService->GetCampusRoles($req);
            return response()->json($this->SetListResponse(RoleResource::collection($result),'Roles'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetById(int $id)
    {
        try {
            $result = $this->roleService->GetById($id);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse());
            }
            return response()->json($this->SetSingleResponse(new RoleResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function update(RoleRequest $request)
    {
        try {
            $result = $this->roleService->update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse());
            }
            return response()->json($this->SetUpdateResponse(new RoleResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function delete(int $id)
    {
        try {
            $result = $this->roleService->delete($id);
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse());
            }
            return response()->json($this->SetDeleteResponse());
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function syncPermissions(SyncRolePermissionsRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->roleService->syncPermissions($validated['role_id'], $validated['permission_ids']);
            return response()->json($this->SetUpdateResponse(new RoleResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}



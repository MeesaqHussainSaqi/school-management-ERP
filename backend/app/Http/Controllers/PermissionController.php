<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use App\Http\Resources\Permission\PermissionResource;
use App\Services\PermissionService;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function __construct(protected PermissionService $permissionService) {}

    public function create(PermissionRequest $request)
    {
        try {
            $result = $this->permissionService->create($request->validated());
            return response()->json($this->SetCreateResponse(new PermissionResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetAll(Request $req)
    {
        try {
            $result = $this->permissionService->GetAll($req);
            return response()->json($this->SetGridResponse(PermissionResource::collection($result), [
                'order_by' => $this->orderBy ?? 'id',
                'order_direction' => $this->orderDirection ?? 'desc',
            ]));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetById(int $id)
    {
        try {
            $result = $this->permissionService->GetById($id);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse());
            }
            return response()->json($this->SetSingleResponse(new PermissionResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function update(PermissionRequest $request)
    {
        try {
            $result = $this->permissionService->update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse());
            }
            return response()->json($this->SetUpdateResponse(new PermissionResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function delete(int $id)
    {
        try {
            $result = $this->permissionService->delete($id);
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse());
            }
            return response()->json($this->SetDeleteResponse());
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function getPermissionsTree()
    {
        try {
            $result = $this->permissionService->getPermissionsTree();
            return response()->json($this->SetListResponse($result));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}



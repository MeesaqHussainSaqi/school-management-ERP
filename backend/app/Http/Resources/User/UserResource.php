<?php
namespace App\Http\Resources\User;

use App\Http\Resources\BaseResource;
use App\Http\Resources\Role\RoleResource;
use App\Http\Resources\StaffMapping\StaffSchoolMappingResource;

class UserResource extends BaseResource
{
    public function toArray($request)
    {
        return array_merge([
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'personal_email' => $this->personal_email,
            'phone' => $this->phone,
            'address' => $this->address,
            'is_super_admin' => $this->is_super_admin,
            'staffSchoolMapping' => $this->whenLoaded('staffSchoolMapping', function () {
                return StaffSchoolMappingResource::collection($this->staffSchoolMapping);
            }),
            
            // 'roles' => $this->user->roles,
            // 'active_staff_mapping' => $this->whenLoaded('activeStaffMapping', function () {
            //     return $this->activeStaffMapping
            //         ? new StaffSchoolMappingResource($this->activeStaffMapping)
            //         : null;
            // }),
            'last_login_at' => $this->last_login_at,
            'status' => $this->status,
        ], $this->commonFields());
    }
}
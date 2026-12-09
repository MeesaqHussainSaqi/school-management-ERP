<?php

namespace App\Http\Resources\StaffMapping;

use App\Http\Resources\BaseResource;
use App\Http\Resources\Campus\MiniCampusResource;
use App\Http\Resources\LOV\LOVResource;
use App\Http\Resources\Role\RoleResource;
use App\Http\Resources\School\MiniSchoolResource;
use App\Http\Resources\User\UserMiniResource;
use App\Http\Resources\User\UserResource;

class StaffSchoolMappingResource extends BaseResource
{
    public function toArray($request)
    {
        return array_merge([
            'id' => $this->id,
            'user_id' => $this->user_id,
            'school_id' => $this->school_id,
            'campus_id' => $this->campus_id,
            'school_email' => $this->school_email,
            'designation_id' => $this->designation_id,
            'employment_type' => $this->employment_type,
            'started_at' => $this->started_at?->format('Y-m-d'),
            'ended_at' => $this->ended_at?->format('Y-m-d'),
            'status' => $this->status,
            'user' => $this->whenLoaded('user', fn () => new UserResource($this->user)),
            'school' => $this->whenLoaded('school', fn () => new MiniSchoolResource($this->school)),
            'campus' => $this->whenLoaded('campus', fn () => new MiniCampusResource($this->campus)),
            'designation' => $this->whenLoaded('designation', fn () => new LOVResource($this->designation)),
            'role' => $this->whenLoaded('role', fn () => new RoleResource($this->role->first())),
            
        ], $this->commonFields());
    }
}



<?php

namespace App\Http\Resources\StaffMapping;

use App\Http\Resources\Campus\MiniCampusResource;
use App\Http\Resources\School\MiniSchoolResource;
use App\Http\Resources\User\UserMiniResource;
use Illuminate\Http\Resources\Json\JsonResource;

class StaffCampusMappingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => $this->campus->id,
            'user_id' => $this->user_id,
            'user' => $this->user,
            // 'user' => $this->whenLoaded('user', function () {
            //     return new UserMiniResource($this->user_id);
            // }),
            'school_id' => $this->school_id,
            'school' => $this->school,
            // 'school' => $this->whenLoaded('school', function () {
            //     return new MiniSchoolResource($this->schoold_id);
            // }),
            'campus_id' => $this->campus_id,
            'campus' => $this->campus,
            // 'campus' => $this->whenLoaded('campus', function () {
            //     return new MiniCampusResource($this->campus_id);
            // }),
            'designation_id' => $this->designation_id,
            'employment_type' => $this->employment_type,
            'status' => $this->status,
            'started_at' => $this->started_at?->format('Y-m-d'),
            'ended_at' => $this->ended_at?->format('Y-m-d'),
        ];
    }
}


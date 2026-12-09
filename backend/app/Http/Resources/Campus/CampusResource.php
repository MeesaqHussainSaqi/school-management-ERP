<?php

namespace App\Http\Resources\Campus;

use App\Http\Resources\LOV\LOVResource;
use App\Http\Resources\School\MiniSchoolResource;
use App\Http\Resources\School\SchoolResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\User\UserMiniResource;

class CampusResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'school_id' => $this->school_id,
            'school' => $this->whenLoaded('school', function () {
                return new LOVResource($this->school);
            }),
            'name' => $this->name,
            'campus_code' => $this->campus_code,
            'campus_type' => $this->campus_type,
            'is_main_campus' => $this->is_main_campus,
            
            // Contact Information
            'email' => $this->email,
            'phone' => $this->phone,
            
            // Address Information
            'address' => $this->address,
            'city_id' => $this->city_id,
            'province_id' => $this->province_id,
            'country_id' => $this->country_id,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            
            'classroom_count' => $this->classroom_count,
            
            // Operational Details
            'established_date' => $this->established_date?->format('Y-m-d'),
            'status' => $this->status,
            
            // seetings
            'time_zone' => $this->time_zone,
            'date_format' => $this->date_format,
            
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,

            'created_by' => $this->whenLoaded('createdBy', function () {
                return new UserMiniResource($this->createdBy);
            }),
            'updated_by' => $this->whenLoaded('updatedBy', function () {
                return new UserMiniResource($this->updatedBy);
            }),
            'deleted_by' => $this->whenLoaded('deletedBy', function () {
                return new UserMiniResource($this->deletedBy);
            }),
            
            // Include relationships if loaded
            'school' => new MiniSchoolResource($this->whenLoaded('school')),
        ];
    }
}

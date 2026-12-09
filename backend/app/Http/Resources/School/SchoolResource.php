<?php

namespace App\Http\Resources\School;

use App\Http\Resources\Campus\CampusResource;
use App\Http\Resources\LOV\LOVResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\User\UserMiniResource;

class SchoolResource extends JsonResource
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
            'name' => $this->name,
            'school_code' => $this->school_code,
            'school_type' => $this->school_type,
            'country_id' => $this->country_id,
            'country' => $this->whenLoaded('country', function () {
                return new LOVResource($this->country);
            }),
            'registration_number' => $this->registration_number,
            'established_date' => $this->established_date?->format('Y-m-d'),
            'logo' => $this->logo,
            'website' => $this->website,
            'central_email' => $this->central_email,
            'central_phone' => $this->central_phone,
            'status' => $this->status,
            'settings' => $this->settings,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,

            // Audit relations when loaded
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
            'campuses' => CampusResource::collection($this->whenLoaded('campuses')),
        ];
    }
}


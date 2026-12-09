<?php

namespace App\Http\Resources\Holiday;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\User\UserMiniResource;

class HolidayResource extends JsonResource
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
            'campus_id' => $this->campus_id,
            'academic_year' => $this->academic_year,
            'title' => $this->title,
            'description' => $this->description,
            'start' => $this->start_date ? $this->start_date->toISOString() : null,
            'end' => $this->end_date ? $this->end_date->toISOString() : null,
            'holidayType' => $this->holiday_type,
            'eventColor' => $this->color_code,
            'isRecurring' => $this->is_recurring,
            'appliesToClasses' => $this->applies_to_classes,
            'appliesToAll' => $this->applies_to_all,
            'isActive' => $this->is_active,
            'remarks' => $this->remarks,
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
        ];
    }
}


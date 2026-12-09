<?php

namespace App\Http\Resources\Event;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\User\UserMiniResource;

class EventResource extends JsonResource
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
            'eventType' => $this->event_type,
            'isAllDay' => $this->is_all_day,
            'eventColor' => $this->color_code,
            'appliesToClasses' => $this->applies_to_classes,
            'appliesToAll' => $this->applies_to_all,
            'isRecurring' => $this->is_recurring,
            'recurringType' => $this->recurring_type,
            'recurringInterval' => $this->recurring_interval,
            'recurringEndDate' => $this->recurring_end_date,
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


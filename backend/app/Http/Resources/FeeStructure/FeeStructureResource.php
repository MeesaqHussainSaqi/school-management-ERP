<?php

namespace App\Http\Resources\FeeStructure;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\User\UserMiniResource;
use App\Http\Resources\Campus\MiniCampusResource;
use App\Http\Resources\Class\ClassResource;
use App\Http\Resources\Section\SectionResource;

class FeeStructureResource extends JsonResource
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
            'campus_id' => $this->campus_id,
            'class_id' => $this->class_id,
            'academic_year' => $this->academic_year,
            'name' => $this->name,
            'description' => $this->description,
            'effective_from' => $this->effective_from?->format('Y-m-d'),
            'effective_to' => $this->effective_to?->format('Y-m-d'),
            'total_annual_amount' => $this->total_annual_amount,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,

            // Related data
            'campus' => $this->whenLoaded('campus', function () {
                return new MiniCampusResource($this->campus);
            }),
            'class' => $this->whenLoaded('class', function () {
                return [
                    'id' => $this->class->id,
                    'name' => $this->class->name,
                    'academic_year' => $this->class->academic_year,
                ];
            }),
            'section' => $this->whenLoaded('section', function () {
                return [
                    'id' => $this->section->id,
                    'name' => $this->section->name,
                ];
            }),
            'items' => $this->whenLoaded('items', function () {
                return FeeStructureItemResource::collection($this->items);
            }),
            'items_count' => $this->when(isset($this->items_count), $this->items_count),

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


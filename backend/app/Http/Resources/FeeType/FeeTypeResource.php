<?php

namespace App\Http\Resources\FeeType;

use App\Http\Resources\LOV\LOVResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\User\UserMiniResource;

class FeeTypeResource extends JsonResource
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
            'name' => $this->name,
            'code' => $this->code,
            'category_id' => $this->category_id,
            'description' => $this->description,
            'is_refundable' => $this->is_refundable,
            'is_optional' => $this->is_optional,
            'is_prorated' => $this->is_prorated,
            'gl_account_code' => $this->gl_account_code,
            'display_order' => $this->display_order,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
            'category' => $this->whenLoaded('category', function () {
                return new LOVResource($this->category);
            }),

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


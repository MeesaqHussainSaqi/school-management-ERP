<?php

namespace App\Http\Resources\Campus;

use App\Http\Resources\LOV\LOVResource;
use App\Http\Resources\School\SchoolResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\User\UserMiniResource;

class MiniCampusResource extends JsonResource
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
            'name' => $this->name,
            'campus_code' => $this->campus_code,
            'is_main_campus' => $this->is_main_campus,
            'status' => $this->status,
        ];
    }
}

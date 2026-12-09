<?php

namespace App\Http\Resources\School;

use App\Http\Resources\Campus\CampusResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\User\UserMiniResource;

class MiniSchoolResource extends JsonResource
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
            'registration_number' => $this->registration_number,
            'logo' => $this->logo,
            'status' => $this->status,
        ];
    }
}


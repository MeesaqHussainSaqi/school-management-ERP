<?php

namespace App\Http\Resources\StaffMapping;

use App\Http\Resources\Campus\MiniCampusResource;
use Illuminate\Http\Resources\Json\JsonResource;

class StaffSchoolGroupedResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        // Get the first mapping for school-level data
        $firstMapping = $this->resource['mappings']->first();
        
        return [
            'id' => $firstMapping->id,
            'user_id' => $firstMapping->user_id,
            'school_id' => $firstMapping->school_id,
            'user' => [
                'id' => $firstMapping->user->id,
                'first_name' => $firstMapping->user->first_name,
                'last_name' => $firstMapping->user->last_name,
                'status' => $firstMapping->user->status,
                'personal_email' => $firstMapping->user->personal_email,
            ],
            'school' => [
                'id' => $firstMapping->school->id,
                'name' => $firstMapping->school->name,
                'school_code' => $firstMapping->school->school_code,
                'school_type' => $firstMapping->school->school_type,
                'status' => $firstMapping->school->status,
                'campuses' => MiniCampusResource::collection(
                    $this->resource['mappings']
                        ->filter(fn($m) => $m->campus)
                        ->map(fn($m) => $m->campus)
                        ->unique('id')
                        ->values()
                ),
            ],
        ];
    }
}


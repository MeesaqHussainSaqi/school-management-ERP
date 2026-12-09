<?php

namespace App\Http\Resources\AcademicYear;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AcademicYearResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'school_id'  => $this->school_id,
            'campus_id'  => $this->campus_id,
            'year_label' => $this->year_label,
            'start_date' => $this->start_date?->format('Y-m-d'),
            'end_date'   => $this->end_date?->format('Y-m-d'),
            'is_current' => $this->is_current,
            'status'     => $this->status,
            'remarks'    => $this->remarks,
        ];
    }
}
<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentGuardianResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student_profile_id' => $this->student_profile_id,
            
            // Guardian Information
            'guardian_name' => $this->guardian_name,
            'relation' => $this->relation,
            'guardian_type' => $this->guardian_type,
            'is_primary_contact' => $this->is_primary_contact,
            
            // Identification
            'cnic' => $this->cnic,
            'passport_number' => $this->passport_number,
            'nationality' => $this->nationality,
            
            // Contact Details
            'phone' => $this->phone,
            'alternate_phone' => $this->alternate_phone,
            'email' => $this->email,
            'whatsapp' => $this->whatsapp,
            
            // Professional Details
            'occupation' => $this->occupation,
            'employer_name' => $this->employer_name,
            'office_address' => $this->office_address,
            'office_phone' => $this->office_phone,
            'monthly_income' => $this->monthly_income,
            
            // Address
            'residential_address' => $this->residential_address,
            'city_id' => $this->city_id,
            'city' => $this->when($this->relationLoaded('city'), function () {
                return [
                    'id' => $this->city->id,
                    'name' => $this->city->name,
                ];
            }),
            'province_id' => $this->province_id,
            'country_id' => $this->country_id,
            
            // Additional
            'education_level' => $this->education_level,
            'can_pickup_student' => $this->can_pickup_student,
            'is_authorized_for_decisions' => $this->is_authorized_for_decisions,
            'receive_notifications' => $this->receive_notifications,
            
            // Media
            'photo' => $this->photo,
            'cnic_copy' => $this->cnic_copy,
            
            // Status
            'status' => $this->status,
            'remarks' => $this->remarks,
            
            // Helpers
            'is_primary' => $this->isPrimary(),
            'can_contact' => $this->canContact(),
            
            // Audit
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}






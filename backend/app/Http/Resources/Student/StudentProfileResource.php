<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentProfileResource extends JsonResource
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
            'student_unique_id' => $this->student_unique_id,
            
            // Personal Information
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'full_name' => $this->full_name,
            'date_of_birth' => $this->date_of_birth?->format('Y-m-d'),
            'age' => $this->age,
            'gender' => $this->gender,
            'blood_group' => $this->blood_group,
            'birth_place' => $this->birth_place,
            
            // Identification
            'cnic_b_form' => $this->cnic_b_form,
            'passport_number' => $this->passport_number,
            'nationality' => $this->nationality,
            'religion' => $this->religion,
            'mother_tongue' => $this->mother_tongue,
            
            // Contact Information
            'student_email' => $this->student_email,
            'student_phone' => $this->student_phone,
            'permanent_address' => $this->permanent_address,
            'city_id' => $this->city_id,
            'city' => $this->when($this->relationLoaded('city'), function () {
                return [
                    'id' => $this->city?->id,
                    'name' => $this->city?->name,
                ];
            }),
            'province_id' => $this->province_id,
            'province' => $this->when($this->relationLoaded('province'), function () {
                return [
                    'id' => $this->province?->id,
                    'name' => $this->province?->name,
                ];
            }),
            'country_id' => $this->country_id,
            'country' => $this->when($this->relationLoaded('country'), function () {
                return [
                    'id' => $this->country?->id,
                    'name' => $this->country?->name,
                ];
            }),
            
            // Medical Information
            'medical_conditions' => $this->medical_conditions,
            'allergies' => $this->allergies,
            'special_needs' => $this->special_needs,
            'disabilities' => $this->disabilities,
            
            // Media
            'student_photo' => $this->student_photo,
            'birth_certificate' => $this->birth_certificate,
            'cnic_b_form_copy' => $this->cnic_b_form_copy,
            
            // Status
            'status' => $this->status,
            'remarks' => $this->remarks,
            'settings' => $this->settings,
            
            // Relationships
            'current_enrollment' => $this->when($this->relationLoaded('currentEnrollment'), function () {
                return new StudentEnrollmentResource($this->currentEnrollment);
            }),
            
            'guardians' => $this->when($this->relationLoaded('guardians'), function () {
                return StudentGuardianResource::collection($this->guardians);
            }),
            
            'enrollments' => $this->when($this->relationLoaded('enrollments'), function () {
                return StudentEnrollmentResource::collection($this->enrollments);
            }),
            
            'academic_records' => $this->when($this->relationLoaded('academicRecords'), function () {
                return StudentAcademicRecordResource::collection($this->academicRecords);
            }),
            
            'documents' => $this->when($this->relationLoaded('documents'), function () {
                return StudentDocumentResource::collection($this->documents);
            }),
            
            // Audit
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ];
    }
}






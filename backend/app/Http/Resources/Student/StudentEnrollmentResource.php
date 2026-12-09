<?php

namespace App\Http\Resources\Student;

use App\Http\Resources\School\SchoolResource;
use App\Http\Resources\Campus\CampusResource;
use App\Http\Resources\Class\ClassResource;
use App\Http\Resources\Section\SectionResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentEnrollmentResource extends JsonResource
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
            
            // References
            'school_id' => $this->school_id,
            'school' => $this->when($this->relationLoaded('school'), function () {
                return new SchoolResource($this->school);
            }),
            
            'campus_id' => $this->campus_id,
            'campus' => $this->when($this->relationLoaded('campus'), function () {
                return new CampusResource($this->campus);
            }),
            
            'class_id' => $this->class_id,
            'class' => $this->when($this->relationLoaded('schoolClass'), function () {
                return new ClassResource($this->schoolClass);
            }),
            
            'section_id' => $this->section_id,
            'section' => $this->when($this->relationLoaded('section'), function () {
                return new SectionResource($this->section);
            }),
            
            // Enrollment Details
            'admission_number' => $this->admission_number,
            'roll_number' => $this->roll_number,
            'academic_year' => $this->academic_year,
            'enrollment_date' => $this->enrollment_date?->format('Y-m-d'),
            'enrollment_end_date' => $this->enrollment_end_date?->format('Y-m-d'),
            
            // Type & Status
            'enrollment_type' => $this->enrollment_type,
            'status' => $this->status,
            'is_current' => $this->is_current,
            'is_active' => $this->isActive(),
            
            // Previous Info
            'previous_enrollment_id' => $this->previous_enrollment_id,
            'previous_school_name' => $this->previous_school_name,
            'previous_school_details' => $this->previous_school_details,
            
            // Exit Information
            'left_date' => $this->left_date?->format('Y-m-d'),
            'leaving_reason' => $this->leaving_reason,
            'leaving_certificate_number' => $this->leaving_certificate_number,
            'leaving_certificate_date' => $this->leaving_certificate_date?->format('Y-m-d'),
            
            // Financial
            'fee_discount_percentage' => $this->fee_discount_percentage,
            'fee_discount_reason' => $this->fee_discount_reason,
            'is_scholarship' => $this->is_scholarship,
            'scholarship_type' => $this->scholarship_type,
            'scholarship_amount' => $this->scholarship_amount,
            
            // Transport
            'transport_required' => $this->transport_required,
            'pickup_point' => $this->pickup_point,
            'drop_point' => $this->drop_point,
            'route_number' => $this->route_number,
            
            // Additional
            'current_address' => $this->current_address,
            'extra_curricular_activities' => $this->extra_curricular_activities,
            'remarks' => $this->remarks,
            'settings' => $this->settings,
            
            // Duration
            'duration_days' => $this->duration,
            
            // Student Profile
            'student_profile' => $this->when($this->relationLoaded('studentProfile'), function () {
                return [
                    'id' => $this->studentProfile->id,
                    'student_unique_id' => $this->studentProfile->student_unique_id,
                    'full_name' => $this->studentProfile->full_name,
                    'gender' => $this->studentProfile->gender,
                    'date_of_birth' => $this->studentProfile->date_of_birth?->format('Y-m-d'),
                    'student_photo' => $this->studentProfile->student_photo,
                ];
            }),
            
            // Audit
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ];
    }
}






<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentPromotionResource extends JsonResource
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
            
            // Student Info
            'student' => $this->when($this->relationLoaded('studentProfile'), function () {
                return [
                    'id' => $this->studentProfile->id,
                    'student_unique_id' => $this->studentProfile->student_unique_id,
                    'full_name' => $this->studentProfile->full_name,
                ];
            }),
            
            // From Details
            'from_enrollment_id' => $this->from_enrollment_id,
            'from_class_id' => $this->from_class_id,
            'from_class_name' => $this->when($this->relationLoaded('fromClass'), $this->fromClass?->name),
            'from_section_id' => $this->from_section_id,
            'from_section_name' => $this->when($this->relationLoaded('fromSection'), $this->fromSection?->name),
            'from_academic_year' => $this->from_academic_year,
            
            // To Details
            'to_enrollment_id' => $this->to_enrollment_id,
            'to_class_id' => $this->to_class_id,
            'to_class_name' => $this->when($this->relationLoaded('toClass'), $this->toClass?->name),
            'to_section_id' => $this->to_section_id,
            'to_section_name' => $this->when($this->relationLoaded('toSection'), $this->toSection?->name),
            'to_academic_year' => $this->to_academic_year,
            
            // School Info
            'school_id' => $this->school_id,
            'campus_id' => $this->campus_id,
            
            // Promotion Details
            'promotion_type' => $this->promotion_type,
            'promotion_date' => $this->promotion_date?->format('Y-m-d'),
            'academic_record_id' => $this->academic_record_id,
            
            // Academic Criteria
            'percentage' => $this->percentage,
            'grade' => $this->grade,
            'class_rank' => $this->class_rank,
            'attendance_percentage' => $this->attendance_percentage,
            
            // Status & Approval
            'status' => $this->status,
            'approved_by' => $this->approved_by,
            'approved_date' => $this->approved_date?->format('Y-m-d'),
            'approver' => $this->when($this->relationLoaded('approver'), function () {
                return [
                    'id' => $this->approver->id,
                    'name' => $this->approver->first_name . ' ' . $this->approver->last_name,
                ];
            }),
            
            // Conditions
            'conditions' => $this->conditions,
            'conditions_met' => $this->conditions_met,
            'conditions_review_date' => $this->conditions_review_date?->format('Y-m-d'),
            
            // Remarks
            'remarks' => $this->remarks,
            'principal_remarks' => $this->principal_remarks,
            
            // Helpers
            'is_regular' => $this->isRegular(),
            'is_detained' => $this->isDetained(),
            'is_conditional' => $this->isConditional(),
            'is_completed' => $this->isCompleted(),
            
            // Audit
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}






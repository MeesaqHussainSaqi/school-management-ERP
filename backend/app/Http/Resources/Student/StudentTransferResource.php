<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentTransferResource extends JsonResource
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
            'from_school_id' => $this->from_school_id,
            'from_school_name' => $this->when($this->relationLoaded('fromSchool'), $this->fromSchool?->name),
            'from_campus_id' => $this->from_campus_id,
            'from_campus_name' => $this->when($this->relationLoaded('fromCampus'), $this->fromCampus?->name),
            'from_class_id' => $this->from_class_id,
            'from_class_name' => $this->when($this->relationLoaded('fromClass'), $this->fromClass?->name),
            'from_section_id' => $this->from_section_id,
            'from_section_name' => $this->when($this->relationLoaded('fromSection'), $this->fromSection?->name),
            
            // To Details
            'to_enrollment_id' => $this->to_enrollment_id,
            'to_school_id' => $this->to_school_id,
            'to_school_name' => $this->when($this->relationLoaded('toSchool'), $this->toSchool?->name),
            'to_campus_id' => $this->to_campus_id,
            'to_campus_name' => $this->when($this->relationLoaded('toCampus'), $this->toCampus?->name),
            'to_class_id' => $this->to_class_id,
            'to_class_name' => $this->when($this->relationLoaded('toClass'), $this->toClass?->name),
            'to_section_id' => $this->to_section_id,
            'to_section_name' => $this->when($this->relationLoaded('toSection'), $this->toSection?->name),
            
            // Transfer Details
            'transfer_type' => $this->transfer_type,
            'transfer_date' => $this->transfer_date?->format('Y-m-d'),
            'effective_date' => $this->effective_date?->format('Y-m-d'),
            'transfer_certificate_number' => $this->transfer_certificate_number,
            
            // Reason & Approval
            'transfer_reason' => $this->transfer_reason,
            'status' => $this->status,
            'requested_by' => $this->requested_by,
            'requester' => $this->when($this->relationLoaded('requester'), function () {
                return [
                    'id' => $this->requester->id,
                    'name' => $this->requester->first_name . ' ' . $this->requester->last_name,
                ];
            }),
            'approved_by' => $this->approved_by,
            'approved_date' => $this->approved_date?->format('Y-m-d'),
            'approval_remarks' => $this->approval_remarks,
            'approver' => $this->when($this->relationLoaded('approver'), function () {
                return [
                    'id' => $this->approver->id,
                    'name' => $this->approver->first_name . ' ' . $this->approver->last_name,
                ];
            }),
            
            // Clearances
            'fee_cleared' => $this->fee_cleared,
            'library_cleared' => $this->library_cleared,
            'hostel_cleared' => $this->hostel_cleared,
            'transport_cleared' => $this->transport_cleared,
            'clearance_remarks' => $this->clearance_remarks,
            'is_fully_cleared' => $this->isFullyCleared(),
            
            // Documents
            'transfer_certificate' => $this->transfer_certificate,
            'character_certificate' => $this->character_certificate,
            'other_documents' => $this->other_documents,
            
            // Additional
            'remarks' => $this->remarks,
            'settings' => $this->settings,
            
            // Helpers
            'is_completed' => $this->isCompleted(),
            'is_approved' => $this->isApproved(),
            
            // Audit
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}






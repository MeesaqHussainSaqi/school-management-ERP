<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentDocumentResource extends JsonResource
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
            'enrollment_id' => $this->enrollment_id,
            
            // Document Details
            'document_type' => $this->document_type,
            'document_title' => $this->document_title,
            'document_description' => $this->document_description,
            'document_number' => $this->document_number,
            
            // File Information
            'file_path' => $this->file_path,
            'file_name' => $this->file_name,
            'file_type' => $this->file_type,
            'file_size' => $this->file_size,
            'file_size_human' => $this->file_size_human,
            'file_url' => $this->file_url,
            
            // Validity
            'issue_date' => $this->issue_date?->format('Y-m-d'),
            'expiry_date' => $this->expiry_date?->format('Y-m-d'),
            'issued_by' => $this->issued_by,
            'is_expired' => $this->isExpired(),
            
            // Verification
            'is_verified' => $this->is_verified,
            'verified_by' => $this->verified_by,
            'verified_date' => $this->verified_date?->format('Y-m-d'),
            'verification_remarks' => $this->verification_remarks,
            'verifier' => $this->when($this->relationLoaded('verifier'), function () {
                return [
                    'id' => $this->verifier->id,
                    'name' => $this->verifier->first_name . ' ' . $this->verifier->last_name,
                ];
            }),
            
            // Status
            'status' => $this->status,
            'remarks' => $this->remarks,
            
            // Audit
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}






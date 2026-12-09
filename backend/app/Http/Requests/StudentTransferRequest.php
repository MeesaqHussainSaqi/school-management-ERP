<?php

namespace App\Http\Requests;

class StudentTransferRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // References
            'from_enrollment_id' => 'required|exists:student_enrollments,id',

            // To Details (nullable for external school transfers)
            'to_school_id' => 'nullable|exists:schools,id',
            'to_campus_id' => 'nullable|exists:campuses,id',
            'to_class_id' => 'nullable|exists:classes,id',
            'to_section_id' => 'nullable|exists:sections,id',

            // Transfer Details
            'transfer_date' => 'required|date',
            'effective_date' => 'nullable|date|after_or_equal:transfer_date',
            'transfer_certificate_number' => 'nullable|string|max:100',

            // Reason & Approval
            'transfer_reason' => 'required|string',
            'approval_remarks' => 'nullable|string',

            // Clearances
            'fee_cleared' => 'nullable|boolean',
            'library_cleared' => 'nullable|boolean',
            'hostel_cleared' => 'nullable|boolean',
            'transport_cleared' => 'nullable|boolean',
            'clearance_remarks' => 'nullable|string',

            // Additional
            'remarks' => 'nullable|string',

            // For internal campus transfer
            'auto_approve' => 'nullable|boolean',
            
            // Enrollment data for new enrollment at destination
            'enrollment_data' => 'nullable|array',
            'enrollment_data.academic_year' => 'nullable|string|max:20',
            'enrollment_data.enrollment_date' => 'nullable|date',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'from_enrollment_id.required' => 'Current enrollment is required',
            'from_enrollment_id.exists' => 'Selected enrollment does not exist',
            'transfer_date.required' => 'Transfer date is required',
            'transfer_reason.required' => 'Transfer reason is required',
        ];
    }
}






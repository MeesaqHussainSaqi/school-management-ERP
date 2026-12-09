<?php

namespace App\Http\Requests;

class StudentPromotionRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Single Promotion
            'from_enrollment_id' => 'required_without:section_id|exists:student_enrollments,id',
            'to_class_id' => 'required|exists:classes,id',
            'to_section_id' => 'required|exists:sections,id',
            'to_academic_year' => 'required|string|max:20',
            'promotion_type' => 'required|in:regular,skip_grade,detained,conditional,graduated',
            'promotion_date' => 'required|date',
            'academic_record_id' => 'nullable|exists:student_academic_records,id',

            // Academic Criteria
            'percentage' => 'nullable|numeric|min:0|max:100',
            'grade' => 'nullable|string|max:10',
            'class_rank' => 'nullable|integer|min:1',
            'attendance_percentage' => 'nullable|numeric|min:0|max:100',

            // Status & Approval
            'auto_approve' => 'nullable|boolean',

            // Conditional Promotion
            'conditions' => 'nullable|array',
            'conditions_review_date' => 'nullable|date',

            // Remarks
            'remarks' => 'nullable|string',
            'principal_remarks' => 'nullable|string',

            // Bulk Promotion
            'section_id' => 'required_without:from_enrollment_id|exists:sections,id',
            'class_id' => 'nullable|exists:classes,id',
            'from_academic_year' => 'required_with:section_id|string|max:20',
            'term' => 'nullable|string|max:50',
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
            'from_enrollment_id.required_without' => 'Either enrollment ID or section ID is required',
            'section_id.required_without' => 'Either section ID or enrollment ID is required',
            'to_class_id.required' => 'Target class is required',
            'to_section_id.required' => 'Target section is required',
            'to_academic_year.required' => 'Target academic year is required',
            'promotion_type.required' => 'Promotion type is required',
            'promotion_date.required' => 'Promotion date is required',
        ];
    }
}






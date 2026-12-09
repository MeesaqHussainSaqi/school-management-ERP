<?php

namespace App\Http\Requests;

use App\Models\StudentEnrollment;
use Illuminate\Validation\Rule;

class StudentEnrollmentRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return match (true) {
            $this->isMethod('POST') && $this->is('api/students/enrollments/create') => $this->createRules(),
            $this->isMethod('POST') && $this->is('api/students/enrollments/by-school') => $this->getBySchoolRules(),
            $this->isMethod('POST') && $this->is('api/students/enrollments/by-campus') => $this->getByCampusRules(),
            $this->isMethod('POST') && $this->is('api/students/enrollments/by-class') => $this->getByClassRules(),
            $this->isMethod('POST') && $this->is('api/students/enrollments/by-section') => $this->getBySectionRules(),
            $this->isMethod('POST') && $this->is('api/students/enrollments/end') => $this->endRules(),
            $this->isMethod('PUT'), $this->isMethod('PATCH') => $this->updateRules(),
            $this->isMethod('GET') && $this->route('id') => $this->getByIdRules(),
            default => [],
        };
    }

    protected function createRules(): array
    {
        return [
            // References
            'student_profile_id' => 'required|integer|exists:student_profiles,id',
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'required|integer|exists:campuses,id',
            'class_id' => 'required|integer|exists:classes,id',
            'section_id' => 'required|integer|exists:sections,id',

            // Enrollment Details
            'admission_number' => ['nullable', 'string', 'max:50', Rule::unique('student_enrollments', 'admission_number')],
            'roll_number' => 'nullable|string|max:20',
            'academic_year' => 'required|string|max:20',
            'enrollment_date' => 'required|date',
            'enrollment_end_date' => 'nullable|date|after_or_equal:enrollment_date',

            // Enrollment Type
            'enrollment_type' => 'required|in:new_admission,promotion,transfer_in,transfer_campus,re_admission',
            'previous_enrollment_id' => 'nullable|exists:student_enrollments,id',
            'previous_school_name' => 'nullable|string|max:255',
            'previous_school_details' => 'nullable|string',

            // Status
            'status' => 'nullable|in:active,promoted,transferred,graduated,suspended,expelled,dropped_out,on_leave',

            // Exit Information
            'left_date' => 'nullable|date',
            'leaving_reason' => 'nullable|string',
            'leaving_certificate_number' => 'nullable|string|max:100',
            'leaving_certificate_date' => 'nullable|date',

            // Financial
            'fee_discount_percentage' => 'nullable|numeric|min:0|max:100',
            'fee_discount_reason' => 'nullable|string|max:255',
            'is_scholarship' => 'nullable|boolean',
            'scholarship_type' => 'nullable|string|max:255',
            'scholarship_amount' => 'nullable|numeric|min:0',

            // Transport
            'transport_required' => 'nullable|boolean',
            'pickup_point' => 'nullable|string|max:255',
            'drop_point' => 'nullable|string|max:255',
            'route_number' => 'nullable|string|max:50',

            // Additional
            'current_address' => 'nullable|string',
            'extra_curricular_activities' => 'nullable|array',
            'remarks' => 'nullable|string',
            'settings' => 'nullable|array',
        ];
    }

    protected function updateRules(): array
    {
        return array_merge(
            ['id' => 'required|integer|exists:student_enrollments,id'],
            $this->createRules(),
            ['admission_number' => ['nullable', 'string', 'max:50', Rule::unique('student_enrollments', 'admission_number')->ignore($this->input('id'))]],
        );
    }

    protected function getByIdRules(): array
    {
        return [
            'id' => 'required|integer|exists:student_enrollments,id',
        ];
    }

    protected function getBySchoolRules(): array
    {
        return [
            'school_id' => 'required|integer|exists:schools,id',
            ...$this->filterRules(),
        ];
    }

    protected function getByCampusRules(): array
    {
        return [
            'campus_id' => 'required|integer|exists:campuses,id',
            ...$this->filterRules(),
        ];
    }

    protected function getByClassRules(): array
    {
        return [
            'class_id' => 'required|integer|exists:classes,id',
            ...$this->filterRules(),
        ];
    }

    protected function getBySectionRules(): array
    {
        return [
            'section_id' => 'required|integer|exists:sections,id',
            ...$this->filterRules(),
        ];
    }

    protected function filterRules(): array
    {
        return [
            'filters' => 'nullable|array',
            'filters.status' => 'nullable|in:active,promoted,transferred,graduated,suspended,expelled,dropped_out,on_leave',
            'filters.academic_year' => 'nullable|string|max:20',
            'filters.class_id' => 'nullable|integer|exists:classes,id',
            'filters.section_id' => 'nullable|integer|exists:sections,id',
            'filters.search' => 'nullable|string|max:255',
            'page_index' => 'nullable|integer|min:1',
            'page_size' => 'nullable|integer|min:1',
        ];
    }

    protected function endRules(): array
    {
        return [
            'enrollment_id' => 'required|integer|exists:student_enrollments,id',
            'end_date' => 'nullable|date',
            'left_date' => 'nullable|date',
            'leaving_reason' => 'nullable|string',
            'leaving_certificate_number' => 'nullable|string|max:100',
            'leaving_certificate_date' => 'nullable|date',
            'status' => 'nullable|in:transferred,graduated,dropped_out,expelled',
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
            'student_profile_id.required' => 'Student profile is required',
            'student_profile_id.exists' => 'Selected student profile does not exist',
            'school_id.required' => 'School is required',
            'campus_id.required' => 'Campus is required',
            'class_id.required' => 'Class is required',
            'section_id.required' => 'Section is required',
            'academic_year.required' => 'Academic year is required',
            'enrollment_date.required' => 'Enrollment date is required',
            'enrollment_type.required' => 'Enrollment type is required',
            'admission_number.unique' => 'This admission number is already in use',
        ];
    }
}






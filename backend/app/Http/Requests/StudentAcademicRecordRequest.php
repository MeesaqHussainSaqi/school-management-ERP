<?php

namespace App\Http\Requests;

class StudentAcademicRecordRequest extends BaseRequest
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
            'student_profile_id' => 'required|exists:student_profiles,id',
            'enrollment_id' => 'required|exists:student_enrollments,id',
            'school_id' => 'required|exists:schools,id',
            'campus_id' => 'required|exists:campuses,id',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',

            // Academic Period
            'academic_year' => 'required|string|max:20',
            'term' => 'nullable|in:1st_term,2nd_term,3rd_term,annual,semester_1,semester_2',
            'exam_type' => 'nullable|string|max:100',

            // Performance Metrics
            'total_marks' => 'nullable|numeric|min:0',
            'obtained_marks' => 'nullable|numeric|min:0',
            'percentage' => 'nullable|numeric|min:0|max:100',
            'grade' => 'nullable|string|max:10',
            'class_rank' => 'nullable|integer|min:1',
            'section_rank' => 'nullable|integer|min:1',

            // Attendance
            'total_working_days' => 'nullable|integer|min:0',
            'days_present' => 'nullable|integer|min:0',
            'days_absent' => 'nullable|integer|min:0',
            'attendance_percentage' => 'nullable|numeric|min:0|max:100',

            // Conduct & Behavior
            'conduct' => 'nullable|in:excellent,very_good,good,satisfactory,needs_improvement',
            'teacher_remarks' => 'nullable|string',
            'principal_remarks' => 'nullable|string',

            // Promotion Decision
            'result_status' => 'nullable|in:promoted,detained,conditionally_promoted,under_review',
            'is_promoted' => 'nullable|boolean',
            'result_date' => 'nullable|date',

            // Achievements
            'achievements' => 'nullable|array',
            'extra_curricular_performance' => 'nullable|array',

            // Additional
            'subject_wise_marks' => 'nullable|array',
            'remarks' => 'nullable|string',
            'settings' => 'nullable|array',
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
            'enrollment_id.required' => 'Enrollment is required',
            'academic_year.required' => 'Academic year is required',
            'total_marks.min' => 'Total marks cannot be negative',
            'obtained_marks.min' => 'Obtained marks cannot be negative',
        ];
    }
}






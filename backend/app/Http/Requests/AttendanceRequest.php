<?php

namespace App\Http\Requests;

class AttendanceRequest extends BaseRequest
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
     */
    public function rules(): array
    {
        return match (true) {
            $this->isMethod('POST') && $this->is('api/attendance/mark') => $this->markAttendanceRules(),
            default => [],
        };
    }

    /**
     * Validation rules for marking attendance
     */
    protected function markAttendanceRules(): array
    {
        return [
            'campus_id' => 'required|exists:campuses,id',
            'academic_year' => 'required|string|max:20',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'date' => 'required|date',
            'period_number' => 'nullable|integer|min:1|max:10',
            'session_name' => 'nullable|string|max:100',
            'attendance_type' => 'required|in:daily,class_wise',
            'attendances' => 'required|array|min:1',
            'attendances.*.student_id' => 'required|exists:student_profiles,id',
            'attendances.*.attendance_status' => 'required|in:present,absent,late,half_day,leave',
            'attendances.*.remarks' => 'nullable|string|max:500',
        ];
    }
}


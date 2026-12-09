<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentAcademicRecordResource extends JsonResource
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
            
            // School Info
            'school_id' => $this->school_id,
            'school_name' => $this->when($this->relationLoaded('school'), $this->school?->name),
            'campus_id' => $this->campus_id,
            'campus_name' => $this->when($this->relationLoaded('campus'), $this->campus?->name),
            'class_id' => $this->class_id,
            'class_name' => $this->when($this->relationLoaded('schoolClass'), $this->schoolClass?->name),
            'section_id' => $this->section_id,
            'section_name' => $this->when($this->relationLoaded('section'), $this->section?->name),
            
            // Academic Period
            'academic_year' => $this->academic_year,
            'term' => $this->term,
            'exam_type' => $this->exam_type,
            
            // Performance Metrics
            'total_marks' => $this->total_marks,
            'obtained_marks' => $this->obtained_marks,
            'percentage' => $this->percentage,
            'grade' => $this->grade,
            'class_rank' => $this->class_rank,
            'section_rank' => $this->section_rank,
            
            // Attendance
            'total_working_days' => $this->total_working_days,
            'days_present' => $this->days_present,
            'days_absent' => $this->days_absent,
            'attendance_percentage' => $this->attendance_percentage,
            
            // Conduct & Behavior
            'conduct' => $this->conduct,
            'teacher_remarks' => $this->teacher_remarks,
            'principal_remarks' => $this->principal_remarks,
            
            // Promotion Decision
            'result_status' => $this->result_status,
            'is_promoted' => $this->is_promoted,
            'result_date' => $this->result_date?->format('Y-m-d'),
            
            // Achievements
            'achievements' => $this->achievements,
            'extra_curricular_performance' => $this->extra_curricular_performance,
            
            // Additional
            'subject_wise_marks' => $this->subject_wise_marks,
            'remarks' => $this->remarks,
            'settings' => $this->settings,
            
            // Audit
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}






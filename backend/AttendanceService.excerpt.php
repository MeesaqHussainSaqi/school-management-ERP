<?php

namespace App\Services;

use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Curated excerpt from the private source repository.
 * The complete service contains additional reporting operations.
 */
class AttendanceService extends BaseService
{
    public function markAttendance(array $data)
    {
        return DB::transaction(function () use ($data) {
            $markedBy = Auth::id();
            $attendanceRows = $data['attendances'];

            $baseData = [
                'campus_id' => $data['campus_id'],
                'academic_year' => $data['academic_year'],
                'class_id' => $data['class_id'],
                'section_id' => $data['section_id'],
                'date' => $data['date'],
                'attendance_type' => $data['attendance_type'],
                'marked_by' => $markedBy,
                'marked_at' => now(),
            ];

            if ($data['attendance_type'] === 'class_wise') {
                $baseData['period_number'] = $data['period_number'] ?? null;
            }

            $savedRecords = [];

            foreach ($attendanceRows as $row) {
                $record = array_merge($baseData, [
                    'student_id' => $row['student_id'],
                    'attendance_status' => $row['attendance_status'],
                    'remarks' => $row['remarks'] ?? null,
                    'created_by' => $markedBy,
                ]);

                $existing = Attendance::where('student_id', $row['student_id'])
                    ->where('date', $data['date'])
                    ->where('attendance_type', $data['attendance_type'])
                    ->where('period_number', $baseData['period_number'] ?? null)
                    ->first();

                if ($existing) {
                    $existing->update([
                        'attendance_status' => $row['attendance_status'],
                        'remarks' => $row['remarks'] ?? null,
                        'marked_by' => $markedBy,
                        'marked_at' => now(),
                        'updated_by' => $markedBy,
                    ]);

                    $savedRecords[] = $existing;
                } else {
                    $savedRecords[] = Attendance::create($record);
                }
            }

            return [
                'total_marked' => count($savedRecords),
                'attendances' => $savedRecords,
            ];
        });
    }
}

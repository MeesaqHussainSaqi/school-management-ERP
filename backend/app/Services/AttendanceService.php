<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\StudentEnrollment;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AttendanceService extends BaseService
{
    /**
     * Mark attendance for students
     */
    public function markAttendance(array $data)
    {
        return DB::transaction(function () use ($data) {
            $marked_by = Auth::id();
            $attendances_data = $data['attendances'];
            $base_data = [
                'campus_id' => $data['campus_id'],
                'academic_year' => $data['academic_year'],
                'class_id' => $data['class_id'],
                'section_id' => $data['section_id'],
                'date' => $data['date'],
                'attendance_type' => $data['attendance_type'],
                'marked_by' => $marked_by,
                'marked_at' => now(),
            ];

            if ($data['attendance_type'] === 'class_wise') {
                $base_data['period_number'] = $data['period_number'] ?? null;
            }

            $created_attendances = [];

            foreach ($attendances_data as $attendance) {
                $attendance_record = array_merge($base_data, [
                    'student_id' => $attendance['student_id'],
                    'attendance_status' => $attendance['attendance_status'],
                    'remarks' => $attendance['remarks'] ?? null,
                    'created_by' => $marked_by,
                ]);

                // Check if attendance already exists
                $existing = Attendance::where('student_id', $attendance['student_id'])
                    ->where('date', $data['date'])
                    ->where('attendance_type', $data['attendance_type'])
                    ->where('period_number', $base_data['period_number'] ?? null)
                    ->first();

                if ($existing) {
                    // Update existing attendance
                    $existing->update([
                        'attendance_status' => $attendance['attendance_status'],
                        'remarks' => $attendance['remarks'] ?? null,
                        'marked_by' => $marked_by,
                        'marked_at' => now(),
                        'updated_by' => $marked_by,
                    ]);
                    $created_attendances[] = $existing;
                } else {
                    // Create new attendance
                    $created_attendances[] = Attendance::create($attendance_record);
                }
            }

            return [
                'total_marked' => count($created_attendances),
                'attendances' => $created_attendances,
            ];
        });
    }

    /**
     * Get students for attendance marking
     */
    public function getStudentsForAttendance(array $data)
    {
        try {
            $class_id = $data['class_id'];
            $section_id = $data['section_id'];
            $campus_id = $data['campus_id'];
            $academic_year = $data['academic_year'];

            // Get enrolled students
            return StudentProfile::select([
                    'student_profiles.id as student_id',
                    'student_profiles.student_unique_id',
                    'student_profiles.first_name',
                    'student_profiles.middle_name',
                    'student_profiles.last_name',
                    'student_profiles.student_photo',
                    'student_enrollments.roll_number'
                ])
                ->join('student_enrollments', 'student_profiles.id', '=', 'student_enrollments.student_profile_id')
                // ->where('student_enrollments.campus_id', $campus_id)
                ->where('student_enrollments.class_id', $class_id)
                ->where('student_enrollments.section_id', $section_id)
                ->where('student_enrollments.academic_year', $academic_year)
                ->where('student_enrollments.is_current', true)
                ->where('student_enrollments.status', 'active')
                ->orderBy('student_enrollments.roll_number')
                ->get()
                ->map(function ($student) {
                    return [
                        'student_id' => $student->student_id,
                        'student_unique_id' => $student->student_unique_id,
                        'first_name' => $student->first_name,
                        'middle_name' => $student->middle_name,
                        'last_name' => $student->last_name,
                        'roll_number' => $student->roll_number,
                        'student_photo' => $student->student_photo,
                        'status' => 'present', // Default status
                        'remarks' => '',
                    ];
                });
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Get attendance by date
     */
    public function getAttendanceByDate(array $data)
    {
        try {
            $query = Attendance::with(['student'])
                ->where('class_id', $data['class_id'])
                ->where('section_id', $data['section_id'])
                ->where('date', $data['date']);

            if (isset($data['attendance_type'])) {
                $query->where('attendance_type', $data['attendance_type']);
            }

            if (isset($data['period_number'])) {
                $query->where('period_number', $data['period_number']);
            }

            return $query->get();
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Get attendance report with pagination
     */
    public function getAttendanceReport(array $data)
    {
        try {
            $page_size = $data['page_size'] ?? 10;
            $page_index = $data['page_index'] ?? 1;
            $search = $data['search'] ?? '';
            $order_by = $data['sort']['order_by'] ?? 'date';
            $order_direction = $data['sort']['order_direction'] ?? 'desc';

            $query = Attendance::with(['student', 'campus'])
                ->where('campus_id', $data['campus_id']);

            // Apply filters
            if (isset($data['class_id'])) {
                $query->where('class_id', $data['class_id']);
            }

            if (isset($data['section_id'])) {
                $query->where('section_id', $data['section_id']);
            }

            if (isset($data['student_id'])) {
                $query->where('student_id', $data['student_id']);
            }

            if (isset($data['start_date'])) {
                $query->where('date', '>=', $data['start_date']);
            }

            if (isset($data['end_date'])) {
                $query->where('date', '<=', $data['end_date']);
            }

            // Search
            if ($search) {
                $query->whereHas('student', function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('student_unique_id', 'like', "%{$search}%");
                });
            }

            // Sorting
            $query->orderBy($order_by, $order_direction);

            // Paginate
            return $query->paginate($page_size, ['*'], 'page', $page_index);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Get student attendance summary
     */
    public function getStudentAttendanceSummary(array $data)
    {
        try {
            $student_id = $data['student_id'];
            $academic_year = $data['academic_year'];

            $query = Attendance::where('student_id', $student_id)
                ->where('academic_year', $academic_year);

            if (isset($data['start_date'])) {
                $query->where('date', '>=', $data['start_date']);
            }

            if (isset($data['end_date'])) {
                $query->where('date', '<=', $data['end_date']);
            }

            $total = $query->count();
            $present = $query->clone()->where('status', 'present')->count();
            $absent = $query->clone()->where('status', 'absent')->count();
            $late = $query->clone()->where('status', 'late')->count();
            $leave = $query->clone()->where('status', 'leave')->count();

            $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;

            return [
                'total' => $total,
                'present' => $present,
                'absent' => $absent,
                'late' => $late,
                'leave' => $leave,
                'percentage' => $percentage,
            ];
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Get class attendance summary
     */
    public function getClassAttendanceSummary(array $data)
    {
        try {
            $class_id = $data['class_id'];
            $section_id = $data['section_id'];
            $academic_year = $data['academic_year'];

            $query = Attendance::where('class_id', $class_id)
                ->where('section_id', $section_id)
                ->where('academic_year', $academic_year);

            if (isset($data['start_date'])) {
                $query->where('date', '>=', $data['start_date']);
            }

            if (isset($data['end_date'])) {
                $query->where('date', '<=', $data['end_date']);
            }

            return $query->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) as absent,
                SUM(CASE WHEN status = "late" THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN status = "leave" THEN 1 ELSE 0 END) as leave
            ')->first();
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Delete attendance record
     */
    public function delete($id)
    {
        try {
            $attendance = Attendance::find($id);

            if (!$attendance) {
                return null;
            }

            $attendance->delete();

            return true;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}

<?php

namespace App\Services;

use App\Http\Resources\Student\StudentEnrollmentResource;
use App\Repositories\Student\StudentEnrollmentRepositoryInterface;
use App\Repositories\Student\StudentProfileRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StudentEnrollmentService extends BaseService
{
    public function __construct(
        protected StudentEnrollmentRepositoryInterface $enrollmentRepository,
        protected StudentProfileRepositoryInterface $studentProfileRepository
    ) {}

    public function create(array $data)
    {
        try {
            DB::beginTransaction();

            // Generate admission number if not provided
            if (empty($data['admission_number'])) {
                $data['admission_number'] = $this->generateAdmissionNumber(
                    $data['school_id'],
                    $data['campus_id']
                );
            }

            // Set as current enrollment
            $data['is_current'] = true;
            $data['status'] = 'active';

            // Set any previous enrollment of this student to non-current
            if (!empty($data['student_profile_id'])) {
                $this->enrollmentRepository->getModel()
                    ->where('student_profile_id', $data['student_profile_id'])
                    ->update(['is_current' => false]);
            }

            // Create enrollment with auto-generated roll number
            $enrollment = $this->enrollmentRepository->createWithRollNumber($data);

            if (!$enrollment) {
                DB::rollBack();
                return $this->SetFailedCreateResponse();
            }

            DB::commit();

            // Load relationships
            $enrollment->load(['studentProfile', 'school', 'campus', 'schoolClass', 'section']);

            return $this->SetCreateResponse(new StudentEnrollmentResource($enrollment));
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function GetBySchoolId($data)
    {
        try {
            $schoolId = $data['school_id'];
            $filters = $data['filters'] ?? [];

            $enrollments = $this->enrollmentRepository->getCurrentEnrollmentsBySchool($schoolId, $filters);

            return $this->SetListResponse(StudentEnrollmentResource::collection($enrollments), 'Enrollments');
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function GetByCampusId($data)
    {
        try {
            $campusId = $data['campus_id'];
            $filters = $data['filters'] ?? [];

            $enrollments = $this->enrollmentRepository->getCurrentEnrollmentsByCampus($campusId, $filters);

            return $this->SetListResponse(StudentEnrollmentResource::collection($enrollments), 'Enrollments');
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function GetByClassId($data)
    {
        try {
            $classId = $data['class_id'];
            $filters = $data['filters'] ?? [];

            $enrollments = $this->enrollmentRepository->getCurrentEnrollmentsByClass($classId, $filters);

            return $this->SetListResponse(StudentEnrollmentResource::collection($enrollments), 'Enrollments');
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function GetBySectionId($data)
    {
        try {
            $sectionId = $data['section_id'];
            $filters = $data['filters'] ?? [];

            $enrollments = $this->enrollmentRepository->getCurrentEnrollmentsBySection($sectionId, $filters);

            return $this->SetListResponse(StudentEnrollmentResource::collection($enrollments), 'Enrollments');
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function GetById($data)
    {
        $enrollment = $this->enrollmentRepository->GetById($data);

        if (!$enrollment) {
            return $this->SetNotFoundResponse();
        }
        // $enrollment->load(['studentProfile', 'school', 'campus', 'schoolClass', 'section']);

        return $this->SetSingleResponse(new StudentEnrollmentResource($enrollment));
    }

    public function update(array $data)
    {
        try {
            $id = $data['id'];
            unset($data['id']);

            $enrollment = $this->enrollmentRepository->updateById($id, $data);

            if (!$enrollment) {
                return $this->SetFailedUpdateResponse();
            }

            $enrollment->load(['studentProfile', 'school', 'campus', 'schoolClass', 'section']);

            return $this->SetUpdateResponse(new StudentEnrollmentResource($enrollment));
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function EndEnrollment(array $data)
    {
        try {
            DB::beginTransaction();

            $enrollmentId = $data['enrollment_id'];
            $enrollment = $this->enrollmentRepository->GetById($enrollmentId);

            if (!$enrollment) {
                DB::rollBack();
                return $this->SetNotFoundResponse();
            }

            $enrollment->is_current = false;
            $enrollment->enrollment_end_date = $data['end_date'] ?? now();
            $enrollment->left_date = $data['left_date'] ?? now();
            $enrollment->leaving_reason = $data['leaving_reason'] ?? null;
            $enrollment->leaving_certificate_number = $data['leaving_certificate_number'] ?? null;
            $enrollment->leaving_certificate_date = $data['leaving_certificate_date'] ?? null;
            $enrollment->status = $data['status'] ?? 'transferred';
            
            $enrollment->save();

            DB::commit();

            return $this->SetUpdateResponse(new StudentEnrollmentResource($enrollment));
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function GetSectionCapacity($data)
    {
        try {
            $sectionId = $data['section_id'];

            if (empty($sectionId)) {
                return $this->SetMissingParameterResponse('section_id');
            }

            $currentCount = $this->enrollmentRepository->getActiveCountBySection($sectionId);
            
            // Get section capacity from Section model
            $section = \App\Models\Section::find($sectionId);
            $capacity = $section ? $section->capacity : null;

            $result = [
                'section_id' => $sectionId,
                'capacity' => $capacity,
                'current_count' => $currentCount,
                'available_seats' => $capacity ? ($capacity - $currentCount) : null,
                'is_full' => $capacity ? ($currentCount >= $capacity) : false,
            ];

            return $this->SetSingleResponse($result);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function GetByAdmissionNumber($data)
    {
        try {
            $admissionNumber = $data['admission_number'];

            if (empty($admissionNumber)) {
                return $this->SetMissingParameterResponse('admission_number');
            }

            $enrollment = $this->enrollmentRepository->findByAdmissionNumber($admissionNumber);

            if (!$enrollment) {
                return $this->SetNotFoundResponse();
            }

            $enrollment->load(['studentProfile', 'school', 'campus', 'schoolClass', 'section']);

            return $this->SetSingleResponse(new StudentEnrollmentResource($enrollment));
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    /**
     * Generate admission number
     */
    protected function generateAdmissionNumber(int $schoolId, int $campusId)
    {
        $year = date('Y');
        
        // Get school and campus codes
        $school = \App\Models\School::find($schoolId);
        $campus = \App\Models\Campus::find($campusId);
        
        $schoolCode = $school ? $school->school_code : 'SCH';
        $campusCode = $campus ? substr($campus->campus_code, -3) : 'CAM';
        
        // Get the last enrollment for this campus this year
        $lastEnrollment = $this->enrollmentRepository->getModel()
            ->where('campus_id', $campusId)
            ->where('admission_number', 'LIKE', "{$schoolCode}-{$campusCode}-{$year}-%")
            ->orderBy('admission_number', 'desc')
            ->first();

        if ($lastEnrollment) {
            // Extract the sequence number and increment
            $parts = explode('-', $lastEnrollment->admission_number);
            $sequence = isset($parts[3]) ? intval($parts[3]) + 1 : 1;
        } else {
            $sequence = 1;
        }

        return sprintf('%s-%s-%s-%04d', $schoolCode, $campusCode, $year, $sequence);
    }
}

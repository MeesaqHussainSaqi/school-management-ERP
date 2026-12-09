<?php

namespace App\Services;

use App\Http\Resources\Student\StudentProfileResource;
use App\Repositories\Student\StudentEnrollmentRepository;
use App\Repositories\Student\StudentEnrollmentRepositoryInterface;
use App\Repositories\Student\StudentProfileRepositoryInterface;
use App\Repositories\Student\StudentGuardianRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StudentProfileService extends BaseService
{
    public function __construct(
        protected StudentProfileRepositoryInterface $studentProfileRepository,
        protected StudentEnrollmentRepositoryInterface $studentEnrollmentRepository,
        protected StudentGuardianRepositoryInterface $guardianRepository
    ) {}

    public function create(array $data)
    {
        try {
            $result = DB::transaction(function () use ($data) {
                // Generate student ID if not provided
                if (empty($data['student_unique_id'])) {
                    $data['personal_info']['student_unique_id'] = $this->generateUniqueStudentId();
                }

                $personalInfo = $data['personal_info'] ?? [];
                $guardians = $data['guardians'] ?? [];
                $enrollment = $data['enrollment'] ?? null;

                // 1. Create student profile
                $studentProfile = $this->studentProfileRepository->create($personalInfo);

                // 2. Create enrollment
                if (!empty($enrollment)) {

                    $enrollment['student_profile_id'] = $studentProfile->id;
                    $enrollment['is_current'] = true;

                    if (empty($enrollment['admission_number'])) {
                        $enrollment['admission_number'] =
                            $this->generateAdmissionNumber($enrollment['school_id'], $enrollment['campus_id']);
                    }

                    $enrollmentModel = $this->studentEnrollmentRepository->create($enrollment);
                }

                // 3. Create guardians
                foreach ($guardians as $guardianData) {
                    $guardianData['student_profile_id'] = $studentProfile->id;
                    $this->guardianRepository->create($guardianData);
                }

                // (optional) Create documents…

                // Load relationships
                $studentProfile->load(['currentEnrollment', 'guardians']);

                return $studentProfile;
            });

        return $this->SetCreateResponse(new StudentProfileResource($result));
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
    protected function generateAdmissionNumber($schoolId, $campusId)
    {
        $year = date('Y');
        $prefix = 'ADM';
        
        // Get the last enrollment created this year for this campus
        $lastEnrollment = \App\Models\StudentEnrollment::where('campus_id', $campusId)
            ->where('admission_number', 'LIKE', "{$prefix}-{$year}-%")
            ->orderBy('admission_number', 'desc')
            ->first();

        if ($lastEnrollment) {
            // Extract the sequence number and increment
            $parts = explode('-', $lastEnrollment->admission_number);
            $sequence = isset($parts[2]) ? intval($parts[2]) + 1 : 1;
        } else {
            $sequence = 1;
        }

        return sprintf('%s-%s-%06d', $prefix, $year, $sequence);
    }

    public function GetByCampusId($data)
    {
        return $this->studentProfileRepository->GetByCampusId($data);
    }

    public function GetById($id, array $relations = [])
    {
        return $this->studentProfileRepository->getCompleteProfile($id, $relations);
    }

    public function update(array $data)
    {
        try {
            DB::beginTransaction();

            $id = $data['id'];
            
            // Separate guardians data
            $guardians = $data['guardians'] ?? null;
            unset($data['guardians'], $data['id']);

            // Update student profile
            $studentProfile = $this->studentProfileRepository->updateById($id, $data);
            
            if (!$studentProfile) {
                DB::rollBack();
                return $this->SetFailedUpdateResponse();
            }

            // Update guardians if provided
            if ($guardians !== null) {
                // Get existing guardian IDs
                $existingGuardianIds = $this->guardianRepository->getByStudentProfile($id)->pluck('id')->toArray();
                $updatedGuardianIds = [];

                foreach ($guardians as $guardianData) {
                    if (isset($guardianData['id']) && in_array($guardianData['id'], $existingGuardianIds)) {
                        // Update existing guardian
                        $guardianId = $guardianData['id'];
                        unset($guardianData['id']);
                        $this->guardianRepository->updateById($guardianId, $guardianData);
                        $updatedGuardianIds[] = $guardianId;
                    } else {
                        // Create new guardian
                        $guardianData['student_profile_id'] = $id;
                        $newGuardian = $this->guardianRepository->create($guardianData);
                        $updatedGuardianIds[] = $newGuardian->id;
                    }
                }

                // Soft delete guardians that were not in the update
                $guardiansToDelete = array_diff($existingGuardianIds, $updatedGuardianIds);
                foreach ($guardiansToDelete as $guardianId) {
                    $this->guardianRepository->delete($guardianId);
                }
            }

            DB::commit();

            // Reload with guardians
            $studentProfile->load('guardians');

            return $this->SetUpdateResponse(new StudentProfileResource($studentProfile));
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function delete(array $data)
    {
        try {
            $id = $data['id'];
            
            // Check if student can be deleted
            $student = $this->studentProfileRepository->findById($id);
            
            if (!$student) {
                return $this->SetNotFoundResponse();
            }

            // Cannot delete if student has active enrollment
            if ($student->hasActiveEnrollment()) {
                return $this->SetValidationErrorResponse(
                    'Student has an active enrollment. Please end the enrollment first.'
                );
            }

            if (!$this->studentProfileRepository->delete($id)) {
                return $this->SetFailedDeleteResponse();
            }

            return $this->SetDeleteResponse();
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function GetAcademicHistory($data)
    {
        try {
            $studentProfileId = $data['student_profile_id'];
            $history = $this->studentProfileRepository->getAcademicHistory($studentProfileId);

            return $this->SetListResponse($history, 'Academic Records');
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function GetEnrollmentHistory($data)
    {
        try {
            $studentProfileId = $data['student_profile_id'];
            $history = $this->studentProfileRepository->getEnrollmentHistory($studentProfileId);

            return $this->SetListResponse($history, 'Enrollments');
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function SearchByName($data)
    {
        try {
            $name = $data['name'];
            
            if (empty($name)) {
                return $this->SetMissingParameterResponse('name');
            }

            $students = $this->studentProfileRepository->searchByName($name);

            return $this->SetListResponse(StudentProfileResource::collection($students), 'Students');
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function GetByUniqueId($data)
    {
        try {
            $uniqueId = $data['unique_id'];
            
            if (empty($uniqueId)) {
                return $this->SetMissingParameterResponse('unique_id');
            }

            $student = $this->studentProfileRepository->findByUniqueId($uniqueId);

            if (!$student) {
                return $this->SetNotFoundResponse();
            }

            return $this->SetSingleResponse(new StudentProfileResource($student));
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    /**
     * Generate unique student ID
     */
    protected function generateUniqueStudentId()
    {
        $year = date('Y');
        $prefix = 'STU';
        
        // Get the last student created this year
        $lastStudent = $this->studentProfileRepository->getModel()
            ->where('student_unique_id', 'LIKE', "{$prefix}-{$year}-%")
            ->orderBy('student_unique_id', 'desc')
            ->first();

        if ($lastStudent) {
            // Extract the sequence number and increment
            $parts = explode('-', $lastStudent->student_unique_id);
            $sequence = isset($parts[2]) ? intval($parts[2]) + 1 : 1;
        } else {
            $sequence = 1;
        }

        return sprintf('%s-%s-%06d', $prefix, $year, $sequence);
    }
}

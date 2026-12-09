<?php

namespace App\Services;

use App\Http\Resources\Student\StudentEnrollmentResource;
use App\Repositories\Student\StudentEnrollmentRepositoryInterface;
use App\Repositories\Student\StudentProfileRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Curated excerpt from the private source repository.
 * Dependencies and base response helpers belong to the full application.
 */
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

            if (empty($data['admission_number'])) {
                $data['admission_number'] = $this->generateAdmissionNumber(
                    $data['school_id'],
                    $data['campus_id']
                );
            }

            $data['is_current'] = true;
            $data['status'] = 'active';

            if (!empty($data['student_profile_id'])) {
                $this->enrollmentRepository->getModel()
                    ->where('student_profile_id', $data['student_profile_id'])
                    ->update(['is_current' => false]);
            }

            $enrollment = $this->enrollmentRepository->createWithRollNumber($data);

            if (!$enrollment) {
                DB::rollBack();
                return $this->SetFailedCreateResponse();
            }

            DB::commit();

            $enrollment->load([
                'studentProfile', 'school', 'campus', 'schoolClass', 'section'
            ]);

            return $this->SetCreateResponse(
                new StudentEnrollmentResource($enrollment)
            );
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return $this->SetServerErrorResponse();
        }
    }
}

<?php

namespace App\Services;

use App\Models\StudentPromotion;
use App\Http\Resources\Student\StudentPromotionResource;
use App\Repositories\Student\StudentEnrollmentRepositoryInterface;
use App\Repositories\Student\StudentAcademicRecordRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StudentPromotionService extends BaseService
{
    public function __construct(
        protected StudentEnrollmentRepositoryInterface $enrollmentRepository,
        protected StudentAcademicRecordRepositoryInterface $academicRecordRepository
    ) {}

    public function create(array $data)
    {
        try {
            DB::beginTransaction();

            // Get current enrollment
            $currentEnrollment = $this->enrollmentRepository->findById($data['from_enrollment_id']);

            if (!$currentEnrollment) {
                DB::rollBack();
                return $this->SetNotFoundResponse('Enrollment');
            }

            // Validate promotion
            $validation = $this->validatePromotion($currentEnrollment);
            if (!$validation['valid']) {
                DB::rollBack();
                return $this->SetValidationErrorResponse($validation['message']);
            }

            // Create promotion record
            $promotion = StudentPromotion::create([
                'student_profile_id' => $currentEnrollment->student_profile_id,
                'from_enrollment_id' => $currentEnrollment->id,
                'school_id' => $currentEnrollment->school_id,
                'campus_id' => $currentEnrollment->campus_id,
                'from_class_id' => $currentEnrollment->class_id,
                'from_section_id' => $currentEnrollment->section_id,
                'from_academic_year' => $currentEnrollment->academic_year,
                'to_class_id' => $data['to_class_id'],
                'to_section_id' => $data['to_section_id'],
                'to_academic_year' => $data['to_academic_year'],
                'promotion_type' => $data['promotion_type'] ?? 'regular',
                'promotion_date' => $data['promotion_date'] ?? now(),
                'academic_record_id' => $data['academic_record_id'] ?? null,
                'percentage' => $data['percentage'] ?? null,
                'grade' => $data['grade'] ?? null,
                'class_rank' => $data['class_rank'] ?? null,
                'attendance_percentage' => $data['attendance_percentage'] ?? null,
                'status' => 'pending',
                'conditions' => $data['conditions'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'principal_remarks' => $data['principal_remarks'] ?? null,
                'created_by' => auth()->id(),
            ]);

            if (!$promotion) {
                DB::rollBack();
                return $this->SetFailedCreateResponse();
            }

            // If auto-approve is enabled
            if (!empty($data['auto_approve']) && $data['auto_approve']) {
                $promotion = $this->approveAndComplete($promotion->id, auth()->id());
            }

            DB::commit();

            $promotion->load(['fromEnrollment', 'toEnrollment', 'fromClass', 'toClass', 'fromSection', 'toSection']);

            return $this->SetCreateResponse(new StudentPromotionResource($promotion));
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function ApprovePromotion(array $data)
    {
        try {
            $promotionId = $data['promotion_id'];
            $approvedBy = auth()->id();

            $promotion = $this->approveAndComplete($promotionId, $approvedBy);

            return $this->SetUpdateResponse(new StudentPromotionResource($promotion), 'Promotion');
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function RejectPromotion(array $data)
    {
        try {
            DB::beginTransaction();

            $promotionId = $data['promotion_id'];
            $reason = $data['reason'];

            $promotion = StudentPromotion::find($promotionId);

            if (!$promotion) {
                DB::rollBack();
                return $this->SetNotFoundResponse('Promotion');
            }

            if ($promotion->status !== 'pending') {
                DB::rollBack();
                return $this->SetValidationErrorResponse('Only pending promotions can be rejected');
            }

            $promotion->status = 'rejected';
            $promotion->remarks = $reason;
            $promotion->save();

            DB::commit();

            return $this->SetUpdateResponse(new StudentPromotionResource($promotion), 'Promotion');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function BulkPromote(array $data)
    {
        try {
            DB::beginTransaction();

            $results = [
                'success' => [],
                'failed' => [],
            ];

            // Get all current enrollments
            if (!empty($data['section_id'])) {
                $enrollments = $this->enrollmentRepository->getCurrentEnrollmentsBySection($data['section_id']);
            } elseif (!empty($data['class_id'])) {
                $enrollments = $this->enrollmentRepository->getCurrentEnrollmentsByClass($data['class_id']);
            } else {
                return $this->SetMissingParameterResponse('section_id or class_id');
            }

            foreach ($enrollments as $enrollment) {
                try {
                    // Get student's academic record for this term/year
                    $academicRecord = $this->academicRecordRepository->getModel()
                        ->where('enrollment_id', $enrollment->id)
                        ->where('academic_year', $data['from_academic_year'])
                        ->where('term', $data['term'] ?? 'annual')
                        ->first();

                    // Determine promotion type based on academic record
                    $promotionType = 'regular';
                    $toClassId = $data['to_class_id'];
                    $toSectionId = $data['to_section_id'] ?? $enrollment->section_id;

                    if ($academicRecord) {
                        if ($academicRecord->result_status === 'detained') {
                            $promotionType = 'detained';
                            $toClassId = $enrollment->class_id; // Same class
                            $toSectionId = $enrollment->section_id; // Same section
                        } elseif ($academicRecord->result_status === 'conditionally_promoted') {
                            $promotionType = 'conditional';
                        }
                    }

                    $promotionData = [
                        'from_enrollment_id' => $enrollment->id,
                        'to_class_id' => $toClassId,
                        'to_section_id' => $toSectionId,
                        'to_academic_year' => $data['to_academic_year'],
                        'promotion_type' => $promotionType,
                        'promotion_date' => $data['promotion_date'] ?? now(),
                        'academic_record_id' => $academicRecord?->id,
                        'percentage' => $academicRecord?->percentage,
                        'grade' => $academicRecord?->grade,
                        'class_rank' => $academicRecord?->class_rank,
                        'attendance_percentage' => $academicRecord?->attendance_percentage,
                        'auto_approve' => $data['auto_approve'] ?? false,
                    ];

                    $response = $this->create($promotionData);

                    if ($response['status'] === 'success') {
                        $results['success'][] = [
                            'enrollment_id' => $enrollment->id,
                            'student_name' => $enrollment->studentProfile->full_name,
                            'promotion_type' => $promotionType,
                        ];
                    } else {
                        $results['failed'][] = [
                            'enrollment_id' => $enrollment->id,
                            'student_name' => $enrollment->studentProfile->full_name,
                            'error' => $response['message'],
                        ];
                    }
                } catch (\Exception $e) {
                    $results['failed'][] = [
                        'enrollment_id' => $enrollment->id,
                        'student_name' => $enrollment->studentProfile->full_name ?? 'Unknown',
                        'error' => $e->getMessage(),
                    ];
                }
            }

            DB::commit();

            return $this->SetSingleResponse($results);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function GetById($id)
    {
        try {
            $promotion = StudentPromotion::with([
                'studentProfile',
                'fromEnrollment',
                'toEnrollment',
                'fromClass',
                'toClass',
                'fromSection',
                'toSection',
                'approver'
            ])->find($id);

            if (!$promotion) {
                return $this->SetNotFoundResponse();
            }

            return $this->SetSingleResponse(new StudentPromotionResource($promotion));
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function GetByAcademicYear($data)
    {
        try {
            $academicYear = $data['academic_year'];
            $schoolId = $data['school_id'];

            if (empty($academicYear) || empty($schoolId)) {
                return $this->SetMissingParameterResponse('academic_year and school_id');
            }

            $promotions = StudentPromotion::where('school_id', $schoolId)
                ->where('to_academic_year', $academicYear)
                ->with(['studentProfile', 'fromClass', 'toClass'])
                ->get();

            return $this->SetListResponse(StudentPromotionResource::collection($promotions), 'Promotions');
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    /**
     * Helper: Approve and complete promotion
     */
    protected function approveAndComplete($promotionId, $approvedBy)
    {
        DB::beginTransaction();

        $promotion = StudentPromotion::findOrFail($promotionId);

        if ($promotion->status !== 'pending') {
            throw new \Exception('Only pending promotions can be approved');
        }

        // End current enrollment
        $currentEnrollment = $promotion->fromEnrollment;
        $currentEnrollment->is_current = false;
        $currentEnrollment->status = 'promoted';
        $currentEnrollment->enrollment_end_date = $promotion->promotion_date;
        $currentEnrollment->save();

        // Create new enrollment
        $newEnrollmentData = [
            'student_profile_id' => $promotion->student_profile_id,
            'school_id' => $promotion->school_id,
            'campus_id' => $promotion->campus_id,
            'class_id' => $promotion->to_class_id,
            'section_id' => $promotion->to_section_id,
            'academic_year' => $promotion->to_academic_year,
            'enrollment_type' => 'promotion',
            'enrollment_date' => $promotion->promotion_date,
            'previous_enrollment_id' => $currentEnrollment->id,
            'is_current' => true,
            'status' => 'active',
            // Copy financial and transport info
            'fee_discount_percentage' => $currentEnrollment->fee_discount_percentage,
            'fee_discount_reason' => $currentEnrollment->fee_discount_reason,
            'is_scholarship' => $currentEnrollment->is_scholarship,
            'scholarship_type' => $currentEnrollment->scholarship_type,
            'scholarship_amount' => $currentEnrollment->scholarship_amount,
            'transport_required' => $currentEnrollment->transport_required,
            'pickup_point' => $currentEnrollment->pickup_point,
            'drop_point' => $currentEnrollment->drop_point,
            'route_number' => $currentEnrollment->route_number,
            'created_by' => $approvedBy,
        ];

        $newEnrollment = $this->enrollmentRepository->createWithRollNumber($newEnrollmentData);

        // Update promotion
        $promotion->to_enrollment_id = $newEnrollment->id;
        $promotion->status = 'completed';
        $promotion->approved_by = $approvedBy;
        $promotion->approved_date = now();
        $promotion->save();

        DB::commit();

        return $promotion->load(['fromEnrollment', 'toEnrollment', 'studentProfile']);
    }

    /**
     * Validate promotion
     */
    protected function validatePromotion($currentEnrollment)
    {
        // Check if enrollment is active
        if (!$currentEnrollment->isActive()) {
            return ['valid' => false, 'message' => 'Cannot promote: Enrollment is not active'];
        }

        // Check if student has pending promotion
        $pendingPromotion = StudentPromotion::where('from_enrollment_id', $currentEnrollment->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($pendingPromotion) {
            return ['valid' => false, 'message' => 'Student already has a pending promotion'];
        }

        return ['valid' => true];
    }
}

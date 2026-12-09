<?php

namespace App\Services;

use App\Models\StudentTransfer;
use App\Http\Resources\Student\StudentTransferResource;
use App\Repositories\Student\StudentEnrollmentRepositoryInterface;
use App\Repositories\Student\StudentProfileRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StudentTransferService extends BaseService
{
    public function __construct(
        protected StudentEnrollmentRepositoryInterface $enrollmentRepository,
        protected StudentProfileRepositoryInterface $studentProfileRepository
    ) {}

    public function create(array $data)
    {
        try {
            DB::beginTransaction();

            // Get current enrollment
            $fromEnrollment = $this->enrollmentRepository->findById($data['from_enrollment_id']);

            if (!$fromEnrollment) {
                DB::rollBack();
                return $this->SetNotFoundResponse('Enrollment');
            }

            // Validate transfer
            $validation = $this->validateTransfer($fromEnrollment);
            if (!$validation['valid']) {
                DB::rollBack();
                return $this->SetValidationErrorResponse($validation['message']);
            }

            // Determine transfer type
            $transferType = $this->determineTransferType($fromEnrollment, $data);

            // Create transfer record
            $transfer = StudentTransfer::create([
                'student_profile_id' => $fromEnrollment->student_profile_id,
                'from_enrollment_id' => $fromEnrollment->id,
                'from_school_id' => $fromEnrollment->school_id,
                'from_campus_id' => $fromEnrollment->campus_id,
                'from_class_id' => $fromEnrollment->class_id,
                'from_section_id' => $fromEnrollment->section_id,
                'to_school_id' => $data['to_school_id'] ?? null,
                'to_campus_id' => $data['to_campus_id'] ?? null,
                'to_class_id' => $data['to_class_id'] ?? null,
                'to_section_id' => $data['to_section_id'] ?? null,
                'transfer_type' => $transferType,
                'transfer_date' => $data['transfer_date'] ?? now(),
                'effective_date' => $data['effective_date'] ?? null,
                'transfer_reason' => $data['transfer_reason'],
                'status' => 'pending',
                'requested_by' => auth()->id(),
                'remarks' => $data['remarks'] ?? null,
                'created_by' => auth()->id(),
            ]);

            if (!$transfer) {
                DB::rollBack();
                return $this->SetFailedCreateResponse();
            }

            DB::commit();

            $transfer->load(['fromEnrollment', 'fromSchool', 'fromCampus', 'toSchool', 'toCampus']);

            return $this->SetCreateResponse(new StudentTransferResource($transfer));
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function ApproveTransfer(array $data)
    {
        try {
            DB::beginTransaction();

            $transferId = $data['transfer_id'];
            $transfer = StudentTransfer::find($transferId);

            if (!$transfer) {
                DB::rollBack();
                return $this->SetNotFoundResponse('Transfer');
            }

            if ($transfer->status !== 'pending') {
                DB::rollBack();
                return $this->SetValidationErrorResponse('Only pending transfers can be approved');
            }

            // Check clearances if required
            if (!empty($data['require_clearance']) && $data['require_clearance']) {
                if (!$transfer->isFullyCleared()) {
                    DB::rollBack();
                    return $this->SetValidationErrorResponse('All clearances must be completed before approval');
                }
            }

            $transfer->status = 'approved';
            $transfer->approved_by = auth()->id();
            $transfer->approved_date = now();
            $transfer->approval_remarks = $data['approval_remarks'] ?? null;
            
            // Set clearances if provided
            if (isset($data['fee_cleared'])) $transfer->fee_cleared = $data['fee_cleared'];
            if (isset($data['library_cleared'])) $transfer->library_cleared = $data['library_cleared'];
            if (isset($data['hostel_cleared'])) $transfer->hostel_cleared = $data['hostel_cleared'];
            if (isset($data['transport_cleared'])) $transfer->transport_cleared = $data['transport_cleared'];
            if (isset($data['clearance_remarks'])) $transfer->clearance_remarks = $data['clearance_remarks'];
            
            $transfer->save();

            DB::commit();

            return $this->SetUpdateResponse(new StudentTransferResource($transfer), 'Transfer');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function CompleteTransfer(array $data)
    {
        try {
            DB::beginTransaction();

            $transferId = $data['transfer_id'];
            $transfer = StudentTransfer::find($transferId);

            if (!$transfer) {
                DB::rollBack();
                return $this->SetNotFoundResponse('Transfer');
            }

            if ($transfer->status !== 'approved') {
                DB::rollBack();
                return $this->SetValidationErrorResponse('Transfer must be approved before completion');
            }

            // End current enrollment
            $fromEnrollment = $transfer->fromEnrollment;
            $fromEnrollment->is_current = false;
            $fromEnrollment->status = 'transferred';
            $fromEnrollment->enrollment_end_date = $transfer->effective_date ?? now();
            $fromEnrollment->left_date = $transfer->effective_date ?? now();
            $fromEnrollment->leaving_reason = $transfer->transfer_reason;
            $fromEnrollment->leaving_certificate_number = $transfer->transfer_certificate_number ?? null;
            $fromEnrollment->save();

            // Create new enrollment at destination (if within same system)
            if ($transfer->to_school_id && $transfer->to_campus_id) {
                $enrollmentData = $data['enrollment_data'] ?? [];
                
                $newEnrollmentData = [
                    'student_profile_id' => $transfer->student_profile_id,
                    'school_id' => $transfer->to_school_id,
                    'campus_id' => $transfer->to_campus_id,
                    'class_id' => $transfer->to_class_id ?? $fromEnrollment->class_id,
                    'section_id' => $transfer->to_section_id ?? $fromEnrollment->section_id,
                    'academic_year' => $enrollmentData['academic_year'] ?? $fromEnrollment->academic_year,
                    'enrollment_type' => $transfer->transfer_type === 'campus_to_campus' ? 'transfer_campus' : 'transfer_in',
                    'enrollment_date' => $transfer->effective_date ?? now(),
                    'previous_enrollment_id' => $fromEnrollment->id,
                    'is_current' => true,
                    'status' => 'active',
                    // Copy some data from previous enrollment
                    'fee_discount_percentage' => $enrollmentData['fee_discount_percentage'] ?? $fromEnrollment->fee_discount_percentage,
                    'is_scholarship' => $enrollmentData['is_scholarship'] ?? $fromEnrollment->is_scholarship,
                    'transport_required' => $enrollmentData['transport_required'] ?? $fromEnrollment->transport_required,
                    'created_by' => auth()->id(),
                ];

                // Merge any additional enrollment data
                $newEnrollmentData = array_merge($newEnrollmentData, $enrollmentData);

                $newEnrollment = $this->enrollmentRepository->createWithRollNumber($newEnrollmentData);

                // Update transfer with new enrollment
                $transfer->to_enrollment_id = $newEnrollment->id;
            }

            // Mark transfer as completed
            $transfer->status = 'completed';
            $transfer->save();

            DB::commit();

            $transfer->load(['fromEnrollment', 'toEnrollment', 'studentProfile']);

            return $this->SetUpdateResponse(new StudentTransferResource($transfer), 'Transfer');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function UpdateClearances(array $data)
    {
        try {
            DB::beginTransaction();

            $transferId = $data['transfer_id'];
            $transfer = StudentTransfer::find($transferId);

            if (!$transfer) {
                DB::rollBack();
                return $this->SetNotFoundResponse('Transfer');
            }

            if (isset($data['fee_cleared'])) $transfer->fee_cleared = $data['fee_cleared'];
            if (isset($data['library_cleared'])) $transfer->library_cleared = $data['library_cleared'];
            if (isset($data['hostel_cleared'])) $transfer->hostel_cleared = $data['hostel_cleared'];
            if (isset($data['transport_cleared'])) $transfer->transport_cleared = $data['transport_cleared'];
            if (isset($data['clearance_remarks'])) $transfer->clearance_remarks = $data['clearance_remarks'];

            $transfer->save();

            DB::commit();

            return $this->SetUpdateResponse(new StudentTransferResource($transfer), 'Transfer');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function CancelTransfer(array $data)
    {
        try {
            DB::beginTransaction();

            $transferId = $data['transfer_id'];
            $reason = $data['reason'];

            $transfer = StudentTransfer::find($transferId);

            if (!$transfer) {
                DB::rollBack();
                return $this->SetNotFoundResponse('Transfer');
            }

            if (!in_array($transfer->status, ['pending', 'approved'])) {
                DB::rollBack();
                return $this->SetValidationErrorResponse('Only pending or approved transfers can be cancelled');
            }

            $transfer->status = 'cancelled';
            $transfer->remarks = $reason;
            $transfer->save();

            DB::commit();

            return $this->SetUpdateResponse(new StudentTransferResource($transfer), 'Transfer');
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
            $transfer = StudentTransfer::with([
                'studentProfile',
                'fromEnrollment',
                'toEnrollment',
                'fromSchool',
                'fromCampus',
                'toSchool',
                'toCampus',
                'requester',
                'approver'
            ])->find($id);

            if (!$transfer) {
                return $this->SetNotFoundResponse();
            }

            return $this->SetSingleResponse(new StudentTransferResource($transfer));
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    public function GetByStudentId($data)
    {
        try {
            $studentProfileId = $data['student_profile_id'];

            $transfers = StudentTransfer::where('student_profile_id', $studentProfileId)
                ->with([
                    'fromEnrollment',
                    'toEnrollment',
                    'fromSchool',
                    'fromCampus',
                    'toSchool',
                    'toCampus',
                    'requester',
                    'approver',
                ])
                ->orderBy('transfer_date', 'desc')
                ->get();

            return $this->SetListResponse(StudentTransferResource::collection($transfers), 'Transfers');
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->SetServerErrorResponse();
        }
    }

    /**
     * Validate transfer
     */
    protected function validateTransfer($fromEnrollment)
    {
        // Check if enrollment is active
        if (!$fromEnrollment->isActive()) {
            return ['valid' => false, 'message' => 'Cannot transfer: Enrollment is not active'];
        }

        // Check if student has pending transfer
        $pendingTransfer = StudentTransfer::where('from_enrollment_id', $fromEnrollment->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($pendingTransfer) {
            return ['valid' => false, 'message' => 'Student already has a pending transfer'];
        }

        return ['valid' => true];
    }

    /**
     * Determine transfer type
     */
    protected function determineTransferType($fromEnrollment, $data)
    {
        // External school (no to_school_id provided)
        if (empty($data['to_school_id'])) {
            return 'school_to_school';
        }

        // Same school, different campus
        if ($data['to_school_id'] == $fromEnrollment->school_id && 
            $data['to_campus_id'] != $fromEnrollment->campus_id) {
            return 'campus_to_campus';
        }

        // Different school
        if ($data['to_school_id'] != $fromEnrollment->school_id) {
            return 'school_to_school';
        }

        // Same campus, different class
        if ($data['to_class_id'] != $fromEnrollment->class_id) {
            return 'class_to_class';
        }

        // Same class, different section
        if ($data['to_section_id'] != $fromEnrollment->section_id) {
            return 'section_to_section';
        }

        throw new \Exception('Invalid transfer configuration');
    }
}

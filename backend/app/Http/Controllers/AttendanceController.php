<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttendanceRequest;
use App\Services\AttendanceService;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct(protected AttendanceService $attendanceService) {}

    /**
     * Mark attendance for students
     */
    public function markAttendance(AttendanceRequest $request)
    {
        try {
            $result = $this->attendanceService->markAttendance($request->validated());
            return response()->json($this->SetCreateResponse($result, 'Attendance'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    /**
     * Get students for attendance marking
     */
    public function getStudentsForAttendance(Request $request)
    {
        try {
            $result = $this->attendanceService->getStudentsForAttendance($request->all());
            return response()->json($this->SetListResponse($result, 'Students'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    /**
     * Get attendance by date
     */
    public function getAttendanceByDate(Request $request)
    {
        try {
            $result = $this->attendanceService->getAttendanceByDate($request->all());
            return response()->json($this->SetListResponse($result, 'Attendance Records'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    /**
     * Get attendance report
     */
    public function getAttendanceReport(Request $request)
    {
        try {
            $result = $this->attendanceService->getAttendanceReport($request->all());
            return response()->json($this->SetGridResponse($result, [
                'order_by' => $request->input('sort.order_by', 'date'),
                'order_direction' => $request->input('sort.order_direction', 'desc'),
            ], 'Attendance Records'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    /**
     * Get student attendance summary
     */
    public function getStudentAttendanceSummary(Request $request)
    {
        try {
            $result = $this->attendanceService->getStudentAttendanceSummary($request->all());
            return response()->json($this->SetSingleResponse($result, 'Attendance Summary'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    /**
     * Get class attendance summary
     */
    public function getClassAttendanceSummary(Request $request)
    {
        try {
            $result = $this->attendanceService->getClassAttendanceSummary($request->all());
            return response()->json($this->SetSingleResponse($result, 'Class Attendance Summary'));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    /**
     * Delete attendance record
     */
    public function delete(Request $request)
    {
        try {
            $result = $this->attendanceService->delete($request->input('id'));
            if (!$result) {
                return response()->json($this->SetNotFoundResponse('Attendance'));
            }
            return response()->json($this->SetDeleteResponse('Attendance'));
        } catch (\Throwable $e) {
            return response()->json($this->SetFailedDeleteResponse('Attendance'));
        }
    }
}

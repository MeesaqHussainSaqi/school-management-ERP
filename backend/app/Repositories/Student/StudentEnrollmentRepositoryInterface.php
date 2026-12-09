<?php

namespace App\Repositories\Student;

use Illuminate\Support\Collection;
interface StudentEnrollmentRepositoryInterface
{
    /**
     * Create a new enrollment
     */
    public function create(array $data);

    /**
     * Update an enrollment
     */
    public function update(array $data);

    /**
     * Update an enrollment by ID
     */
    public function updateById(int $id, array $data);

    /**
     * Delete an enrollment
     */
    public function delete(int $id);

    /**
     * Find enrollment by ID
     */
    public function find(int $id);

    /**
     * Find enrollment by ID
     */
    public function GetById(int $enrollmentId);
    public function getActiveEnrollmentIds(int $campusId, int $classId=-1):Collection;
    /**
     * Find enrollment by admission number
     */
    public function findByAdmissionNumber(string $admissionNumber);

    /**
     * Get current enrollments for a school
     */
    public function getCurrentEnrollmentsBySchool(int $schoolId, array $filters = []);

    /**
     * Get current enrollments for a campus
     */
    public function getCurrentEnrollmentsByCampus(int $campusId, array $filters = []);

    /**
     * Get current enrollments for a class
     */
    public function getCurrentEnrollmentsByClass(int $classId, array $filters = []);

    /**
     * Get current enrollments for a section
     */
    public function getCurrentEnrollmentsBySection(int $sectionId, array $filters = []);

    /**
     * Get students by academic year
     */
    public function getByAcademicYear(string $academicYear, array $filters = []);

    /**
     * Get active enrollments count for a section
     */
    public function getActiveCountBySection(int $sectionId);

    /**
     * Create enrollment with roll number generation
     */
    public function createWithRollNumber(array $data);
}





<?php

namespace App\Repositories\Student;

use App\Repositories\BaseRepository;

interface StudentAcademicRecordRepositoryInterface
{
    /**
     * Create a new academic record
     */
    public function create(array $data);

    /**
     * Update an academic record
     */
    public function update(array $data);

    /**
     * Update an academic record by ID
     */
    public function updateById($id, array $data);

    /**
     * Delete an academic record
     */
    public function delete($id);

    /**
     * Find academic record by ID
     */
    public function find($id);

    /**
     * Find academic record by ID
     */
    public function findById($id);

    /**
     * Get records by student profile
     */
    public function getByStudentProfile(int $studentProfileId, array $filters = []);

    /**
     * Get records by enrollment
     */
    public function getByEnrollment(int $enrollmentId, array $filters = []);

    /**
     * Get records by academic year
     */
    public function getByAcademicYear(string $academicYear, array $filters = []);

    /**
     * Get records by class and term
     */
    public function getByClassAndTerm(int $classId, string $term, string $academicYear);

    /**
     * Get records by section and term
     */
    public function getBySectionAndTerm(int $sectionId, string $term, string $academicYear);

    /**
     * Calculate ranks for a class/section
     */
    public function calculateRanks(int $classId, int $sectionId, string $term, string $academicYear);

    /**
     * Get top performers
     */
    public function getTopPerformers(array $filters = [], int $limit = 10);
}





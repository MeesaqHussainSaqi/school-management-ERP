<?php

namespace App\Repositories\Student;

use App\Repositories\BaseRepository;

interface StudentProfileRepositoryInterface
{
    /**
     * Create a new student profile
     */
    public function create(array $data);

    /**
     * Update a student profile
     */
    public function update(array $data);

    /**
     * Update a student profile by ID
     */
    public function updateById($id, array $data);

    /**
     * Delete a student profile
     */
    public function delete($id);

    /**
     * Find student by ID
     */
    public function find($id);

    /**
     * Find student by ID
     */
    public function findById($id);

    /**
     * Find student by ID or fail
     */
    public function findOrFail($id);

    /**
     * Get the model instance
     */
    public function getModel();

    /**
     * Find student by unique ID
     */
    public function findByUniqueId(string $uniqueId);

    /**
     * Find student by CNIC/B-Form
     */
    public function findByCnicBForm(string $cnicBForm);

    /**
     * Search students by name
     */
    public function searchByName(string $name);

    /**
     * Get students with current enrollment
     */
    public function GetByCampusId(array $data = []);

    /**
     * Get student complete profile with all relationships
     */
    public function getCompleteProfile(int $id, array $relations = []);

    /**
     * Get student academic history
     */
    public function getAcademicHistory(int $studentProfileId);

    /**
     * Get student enrollment history
     */
    public function getEnrollmentHistory(int $studentProfileId);
}





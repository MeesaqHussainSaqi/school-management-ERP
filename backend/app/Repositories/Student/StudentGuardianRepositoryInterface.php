<?php

namespace App\Repositories\Student;

use App\Repositories\BaseRepository;

interface StudentGuardianRepositoryInterface
{
    /**
     * Create a new guardian
     */
    public function create(array $data);

    /**
     * Update a guardian
     */
    public function update(array $data);

    /**
     * Update a guardian by ID
     */
    public function updateById($id, array $data);

    /**
     * Delete a guardian
     */
    public function delete($id);

    /**
     * Find guardian by ID
     */
    public function find($id);

    /**
     * Find guardian by ID
     */
    public function findById($id);

    /**
     * Get guardians by student profile
     */
    public function getByStudentProfile(int $studentProfileId);

    /**
     * Get primary guardian
     */
    public function getPrimaryGuardian(int $studentProfileId);

    /**
     * Get emergency contacts
     */
    public function getEmergencyContacts(int $studentProfileId);

    /**
     * Find guardian by CNIC
     */
    public function findByCnic(string $cnic);

    /**
     * Find guardian by phone
     */
    public function findByPhone(string $phone);
}





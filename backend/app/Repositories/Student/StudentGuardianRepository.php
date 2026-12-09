<?php

namespace App\Repositories\Student;

use App\Models\StudentGuardian;
use App\Repositories\BaseRepository;

class StudentGuardianRepository extends BaseRepository implements StudentGuardianRepositoryInterface
{
    public function __construct(StudentGuardian $model)
    {
        // parent::__construct($model);
        $this->model = $model;
        $this->modelName = class_basename($this->model);
        $this->baseWith = array_merge($this->baseWith, []);
    }

    /**
     * Get guardians by student profile
     */
    public function getByStudentProfile(int $studentProfileId)
    {
        return $this->model
            ->where('student_profile_id', $studentProfileId)
            ->where('status', 'active')
            ->with(['city', 'province', 'country'])
            ->orderBy('guardian_type')
            ->get();
    }

    /**
     * Get primary guardian
     */
    public function getPrimaryGuardian(int $studentProfileId)
    {
        return $this->model
            ->where('student_profile_id', $studentProfileId)
            ->where('guardian_type', 'primary')
            ->where('status', 'active')
            ->with(['city', 'province', 'country'])
            ->first();
    }

    /**
     * Get emergency contacts
     */
    public function getEmergencyContacts(int $studentProfileId)
    {
        return $this->model
            ->where('student_profile_id', $studentProfileId)
            ->where('guardian_type', 'emergency')
            ->where('status', 'active')
            ->get();
    }

    /**
     * Find guardian by CNIC
     */
    public function findByCnic(string $cnic)
    {
        return $this->model
            ->where('cnic', $cnic)
            ->where('status', 'active')
            ->get();
    }

    /**
     * Find guardian by phone
     */
    public function findByPhone(string $phone)
    {
        return $this->model
            ->where(function ($query) use ($phone) {
                $query->where('phone', $phone)
                    ->orWhere('alternate_phone', $phone)
                    ->orWhere('whatsapp', $phone);
            })
            ->where('status', 'active')
            ->get();
    }
}





<?php

namespace App\Repositories\Student;

use App\Models\StudentProfile;
use App\Repositories\BaseRepository;

class StudentProfileRepository extends BaseRepository implements StudentProfileRepositoryInterface
{
    public function __construct(StudentProfile $model)
    {
        // parent::__construct($model);
        $this->model = $model;
        $this->modelName = class_basename($this->model);
        $this->baseWith = array_merge($this->baseWith, []);
    }

    /**
     * Find student by unique ID
     */
    public function findByUniqueId(string $uniqueId)
    {
        return $this->model->where('student_unique_id', $uniqueId)->first();
    }

    /**
     * Find student by CNIC/B-Form
     */
    public function findByCnicBForm(string $cnicBForm)
    {
        return $this->model->where('cnic_b_form', $cnicBForm)->first();
    }

    /**
     * Search students by name
     */
    public function searchByName(string $name)
    {
        return $this->model
            ->where(function ($query) use ($name) {
                $query->where('first_name', 'LIKE', "%{$name}%")
                    ->orWhere('last_name', 'LIKE', "%{$name}%")
                    ->orWhere('middle_name', 'LIKE', "%{$name}%");
            })
            ->get();
    }

    /**
     * Get students with current enrollment
     */
    public function GetByCampusId(array $data = [])
    {
        $campusId = $data['campus_id'] ?? null;
        $status = $data['filters']['status'] ?? null;
        $classId = $data['filters']['class_id'] ?? null;

        $relations = $data['relations'] ?? [];
        // Log::info('FeeInvoiceRepository getByCampusId filters: ' . json_encode($data['filters']));
        $this->searchableColumns = ['first_name', 'last_name', 'student_unique_id'];
        $this->searchableRelations = [
            'currentEnrollment' => ['first_name', 'last_name'],
        ];

        parent::SetPaginationDetails($data);
        $this->query = $this->model->newQuery();

        $this->query->whereHas('currentEnrollment', function ($q) use ($campusId, $classId) {
            $q->where('campus_id', $campusId);

            if (!empty($classId)) {
                $q->where('class_id', $classId);
            }
        });

        if (!empty($data['relations'])) {
            $this->query->with($relations);
        }
        if (!empty($status)) {
            $this->query->where('status', $status);
        }

        $this->applySearch($this->search);

        return parent::GetAll($data);
    }

    /**
     * Get student complete profile with all relationships
     */
    public function getCompleteProfile(int $id, array $relations = [])
    {
         //check if provided relations are allowed
        // if (isset($data['relations']) && is_array($data['relations'])) {
        //     $allowed = array_intersect($data['relations'], $this->model::allowedRelations());
        //     $this->baseWith = array_merge($this->baseWith, $allowed);
        // } 

        $this->query = $this->model->newQuery();
        //merge baseWith and provided relations
        $relations = array_merge($this->baseWith, $relations);
        return $this->query->with($relations)->findOrFail($id);
    }

    /**
     * Get student academic history
     */
    public function getAcademicHistory(int $studentProfileId)
    {
        $student = $this->findOrFail($studentProfileId);
        
        return $student->academicRecords()
            ->with(['enrollment', 'school', 'campus', 'schoolClass', 'section'])
            ->orderBy('academic_year', 'desc')
            ->orderBy('term', 'desc')
            ->get();
    }

    public function getEnrollmentHistory(int $studentProfileId)
    {
        $student = $this->findOrFail($studentProfileId);
        
        return $student->enrollments()
            ->with(['school', 'campus', 'schoolClass', 'section'])
            ->orderBy('enrollment_date', 'desc')
            ->get();
    }

    // public function getPersonalInfo(int $studentProfileId)
    // {
    //     $this->query = $this->model->newQuery();
    //     $this->query->with([
    //         'guardians',
    //         'documents',
    //         'city',
    //         'province',
    //         'country',
    //     ])->findOrFail($studentProfileId);
    // }

}







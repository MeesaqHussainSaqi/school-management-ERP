<?php

namespace App\Repositories\Student;

use App\Models\StudentEnrollment;
use App\Repositories\BaseRepository;
use Illuminate\Support\Collection;

class StudentEnrollmentRepository extends BaseRepository implements StudentEnrollmentRepositoryInterface
{
    public function __construct(StudentEnrollment $model)
    {
        // parent::__construct($model);
        $this->model = $model;
        $this->modelName = class_basename($this->model);
        $this->baseWith = array_merge($this->baseWith, []);
    }
    
    public function getActiveEnrollmentIds(int $campusId, ?int $classId = null): Collection
    {
        $this->query = $this->model->newQuery();
        $this->query->where('campus_id', $campusId)
            ->where('status', 'active');

        if($classId !== null) {
            $this->query->where('class_id', $classId);
        }
        return $this->query->pluck('id');
    }
    /**
     * Find enrollment by admission number
     */
    public function findByAdmissionNumber(string $admissionNumber)
    {
        return $this->model->where('admission_number', $admissionNumber)->first();
    }
    public function GetById($enrollmentId)
    {
        $this->query = $this->model->newQuery();
        $this->query->with('studentProfile');
        // return Parent::GetById($enrollmentId);   
        return $this->query->find($enrollmentId);
    }
    /**
     * Get current enrollments for a school
     */
    public function getCurrentEnrollmentsBySchool(int $schoolId, array $filters = [])
    {
        $query = $this->model
            ->where('school_id', $schoolId)
            ->where('is_current', true)
            ->where('status', 'active')
            ->with(['studentProfile', 'campus', 'schoolClass', 'section']);

        return $this->applyFilters($query, $filters)->get();
    }

    /**
     * Get current enrollments for a campus
     */
    public function getCurrentEnrollmentsByCampus(int $campusId, array $filters = [])
    {
        $query = $this->model
            ->where('campus_id', $campusId)
            ->where('is_current', true)
            ->where('status', 'active')
            ->with(['studentProfile', 'school', 'schoolClass', 'section']);

        return $this->applyFilters($query, $filters)->get();
    }

    /**
     * Get current enrollments for a class
     */
    public function getCurrentEnrollmentsByClass(int $classId, array $filters = [])
    {
        $query = $this->model
            ->where('class_id', $classId)
            ->where('is_current', true)
            ->where('status', 'active')
            ->with(['studentProfile', 'school', 'campus', 'section'])
            ->orderBy('roll_number');

        return $this->applyFilters($query, $filters)->get();
    }

    /**
     * Get current enrollments for a section
     */
    public function getCurrentEnrollmentsBySection(int $sectionId, array $filters = [])
    {
        $query = $this->model
            ->where('section_id', $sectionId)
            ->where('is_current', true)
            ->where('status', 'active')
            ->with(['studentProfile', 'school', 'campus', 'schoolClass'])
            ->orderBy('roll_number');

        return $this->applyFilters($query, $filters)->get();
    }

    /**
     * Get students by academic year
     */
    public function getByAcademicYear(string $academicYear, array $filters = [])
    {
        $query = $this->model
            ->where('academic_year', $academicYear)
            ->with(['studentProfile', 'school', 'campus', 'schoolClass', 'section']);

        return $this->applyFilters($query, $filters)->get();
    }

    /**
     * Get active enrollments count for a section
     */
    public function getActiveCountBySection(int $sectionId)
    {
        return $this->model
            ->where('section_id', $sectionId)
            ->where('is_current', true)
            ->where('status', 'active')
            ->count();
    }

    /**
     * Create enrollment with roll number generation
     */
    public function createWithRollNumber(array $data)
    {
        // Generate roll number if not provided
        if (empty($data['roll_number'])) {
            $data['roll_number'] = $this->generateRollNumber(
                $data['section_id'],
                $data['academic_year']
            );
        }

        return $this->create($data);
    }

    /**
     * Generate roll number for a section
     */
    protected function generateRollNumber(int $sectionId, string $academicYear)
    {
        $lastEnrollment = $this->model
            ->where('section_id', $sectionId)
            ->where('academic_year', $academicYear)
            ->orderBy('roll_number', 'desc')
            ->first();

        if ($lastEnrollment && $lastEnrollment->roll_number) {
            return (int)$lastEnrollment->roll_number + 1;
        }

        return 1;
    }

    /**
     * Apply filters to query
     */
    protected function applyFilters($query, array $filters)
    {
        if (!empty($filters['academic_year'])) {
            $query->where('academic_year', $filters['academic_year']);
        }

        if (!empty($filters['enrollment_type'])) {
            $query->where('enrollment_type', $filters['enrollment_type']);
        }

        if (!empty($filters['is_scholarship'])) {
            $query->where('is_scholarship', $filters['is_scholarship']);
        }

        if (!empty($filters['transport_required'])) {
            $query->where('transport_required', $filters['transport_required']);
        }

        return $query;
    }
}





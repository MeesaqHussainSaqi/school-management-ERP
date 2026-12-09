<?php

namespace App\Repositories\Student;

use App\Models\StudentAcademicRecord;
use App\Repositories\BaseRepository;

class StudentAcademicRecordRepository extends BaseRepository implements StudentAcademicRecordRepositoryInterface
{
    public function __construct(StudentAcademicRecord $model)
    {
        parent::__construct($model);
    }

    /**
     * Get records by student profile
     */
    public function getByStudentProfile(int $studentProfileId, array $filters = [])
    {
        $query = $this->model
            ->where('student_profile_id', $studentProfileId)
            ->with(['enrollment', 'school', 'campus', 'schoolClass', 'section'])
            ->orderBy('academic_year', 'desc')
            ->orderBy('term', 'desc');

        return $this->applyFilters($query, $filters)->get();
    }

    /**
     * Get records by enrollment
     */
    public function getByEnrollment(int $enrollmentId, array $filters = [])
    {
        $query = $this->model
            ->where('enrollment_id', $enrollmentId)
            ->with(['studentProfile', 'school', 'campus', 'schoolClass', 'section'])
            ->orderBy('term', 'desc');

        return $this->applyFilters($query, $filters)->get();
    }

    /**
     * Get records by academic year
     */
    public function getByAcademicYear(string $academicYear, array $filters = [])
    {
        $query = $this->model
            ->where('academic_year', $academicYear)
            ->with(['studentProfile', 'enrollment', 'school', 'campus', 'schoolClass', 'section']);

        return $this->applyFilters($query, $filters)->get();
    }

    /**
     * Get records by class and term
     */
    public function getByClassAndTerm(int $classId, string $term, string $academicYear)
    {
        return $this->model
            ->where('class_id', $classId)
            ->where('term', $term)
            ->where('academic_year', $academicYear)
            ->with(['studentProfile', 'enrollment', 'section'])
            ->orderBy('class_rank')
            ->get();
    }

    /**
     * Get records by section and term
     */
    public function getBySectionAndTerm(int $sectionId, string $term, string $academicYear)
    {
        return $this->model
            ->where('section_id', $sectionId)
            ->where('term', $term)
            ->where('academic_year', $academicYear)
            ->with(['studentProfile', 'enrollment'])
            ->orderBy('section_rank')
            ->get();
    }

    /**
     * Calculate ranks for a class/section
     */
    public function calculateRanks(int $classId, int $sectionId, string $term, string $academicYear)
    {
        // Get all records for this class/section/term
        $records = $this->model
            ->where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->where('term', $term)
            ->where('academic_year', $academicYear)
            ->orderBy('percentage', 'desc')
            ->get();

        // Calculate section ranks
        $sectionRank = 1;
        foreach ($records as $record) {
            $record->section_rank = $sectionRank++;
            $record->save();
        }

        // Calculate class ranks (across all sections of the class)
        $classRecords = $this->model
            ->where('class_id', $classId)
            ->where('term', $term)
            ->where('academic_year', $academicYear)
            ->orderBy('percentage', 'desc')
            ->get();

        $classRank = 1;
        foreach ($classRecords as $record) {
            $record->class_rank = $classRank++;
            $record->save();
        }

        return true;
    }

    /**
     * Get top performers
     */
    public function getTopPerformers(array $filters = [], int $limit = 10)
    {
        $query = $this->model
            ->with(['studentProfile', 'enrollment', 'school', 'campus', 'schoolClass', 'section'])
            ->orderBy('percentage', 'desc');

        $query = $this->applyFilters($query, $filters);

        return $query->limit($limit)->get();
    }

    /**
     * Apply filters to query
     */
    protected function applyFilters($query, array $filters)
    {
        if (!empty($filters['academic_year'])) {
            $query->where('academic_year', $filters['academic_year']);
        }

        if (!empty($filters['term'])) {
            $query->where('term', $filters['term']);
        }

        if (!empty($filters['exam_type'])) {
            $query->where('exam_type', $filters['exam_type']);
        }

        if (!empty($filters['result_status'])) {
            $query->where('result_status', $filters['result_status']);
        }

        if (!empty($filters['is_promoted'])) {
            $query->where('is_promoted', $filters['is_promoted']);
        }

        if (!empty($filters['school_id'])) {
            $query->where('school_id', $filters['school_id']);
        }

        if (!empty($filters['campus_id'])) {
            $query->where('campus_id', $filters['campus_id']);
        }

        if (!empty($filters['class_id'])) {
            $query->where('class_id', $filters['class_id']);
        }

        if (!empty($filters['section_id'])) {
            $query->where('section_id', $filters['section_id']);
        }

        return $query;
    }
}







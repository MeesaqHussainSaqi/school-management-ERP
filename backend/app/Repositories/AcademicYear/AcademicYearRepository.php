<?php

namespace App\Repositories\AcademicYear;

use App\Models\AcademicYear;
use App\Repositories\AcademicYear\AcademicYearRepositoryInterface;
use App\Repositories\BaseRepository;
use Illuminate\Support\Collection;

class AcademicYearRepository extends BaseRepository implements AcademicYearRepositoryInterface
{
    public function __construct(AcademicYear $model)
    {
        $this->model = $model;
        $this->modelName = class_basename($this->model);
    }

    public function getAllForCampus(int $campusId): Collection
    {
        return $this->model
            ->where('campus_id', $campusId)
            ->orderByDesc('start_date')
            ->get();
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function getCurrent(int $campusId): ?AcademicYear
    {
        return $this->model
            ->where('campus_id', $campusId)
            ->where('is_current', true)
            ->first();
    }

    public function findByLabel(int $campusId, string $yearLabel): ?AcademicYear
    {
        return $this->model
            ->where('campus_id', $campusId)
            ->where('year_label', $yearLabel)
            ->first();
    }

    public function create(array $data): AcademicYear
    {
        return $this->model->create($data);
    }

    public function update(array $data): AcademicYear
    {
        $academicYear = $this->model->findOrFail($data['id']);
        $academicYear->update($data);
        return $academicYear->fresh();
    }

    public function delete($id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function clearCurrentForCampus(int $campusId): void
    {
        $this->model
            ->where('campus_id', $campusId)
            ->where('is_current', true)
            ->update(['is_current' => false]);
    }

    public function markCurrent(int $id): AcademicYear
    {
        $academicYear = $this->model->findOrFail($id);
        $academicYear->update(['is_current' => true, 'status' => 'active']);
        return $academicYear->fresh();
    }
}
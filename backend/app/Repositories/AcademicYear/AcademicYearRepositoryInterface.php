<?php

namespace App\Repositories\AcademicYear;

use App\Models\AcademicYear;
use Illuminate\Support\Collection;

interface AcademicYearRepositoryInterface
{
    public function getAllForCampus(int $campusId): Collection;

    public function find(int $id);

    public function getCurrent(int $campusId): ?AcademicYear;

    public function findByLabel(int $campusId, string $yearLabel): ?AcademicYear;

    public function create(array $data): AcademicYear;

    public function update(array $data): AcademicYear;

    public function delete($id): bool;

    public function clearCurrentForCampus(int $campusId): void;

    public function markCurrent(int $id): AcademicYear;
}
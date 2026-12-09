<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Repositories\AcademicYear\AcademicYearRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class AcademicYearService
{
    public function __construct(
        protected AcademicYearRepositoryInterface $repository
    ) {}

    public function listForCampus(int $campusId): Collection
    {
        return $this->repository->getAllForCampus($campusId);
    }

    public function find(int $id): AcademicYear
    {
        $academicYear = $this->repository->find($id);

        if (! $academicYear) {
            throw new InvalidArgumentException("Academic year [{$id}] not found.");
        }

        return $academicYear;
    }

    public function getCurrent(int $campusId): ?AcademicYear
    {
        return $this->repository->getCurrent($campusId);
    }

    public function create(array $data): AcademicYear
    {
        // Log::info(['Creating academic year with data: ' => $data]);
        $this->assertUniqueLabel($data['campus_id'], $data['year_label']);
        $this->assertValidDateRange($data['start_date'], $data['end_date']);

        return $this->repository->create($data);
    }

    public function update(int $id, array $data): AcademicYear
    {
        $academicYear = $this->find($id);
        $data['id'] = $id; // Ensure the ID is included in the data for the repository update

        if (isset($data['year_label']) && $data['year_label'] !== $academicYear->year_label) {
            $this->assertUniqueLabel($academicYear->campus_id, $data['year_label']);
        }

        $start = $data['start_date'] ?? $academicYear->start_date;
        $end = $data['end_date'] ?? $academicYear->end_date;
        $this->assertValidDateRange($start, $end);

        return $this->repository->update($data);
    }

    public function delete(int $id): bool
    {
        $academicYear = $this->find($id);

        if ($academicYear->is_current) {
            throw new InvalidArgumentException(
                'Cannot delete the current academic year. Set another year as current first.'
            );
        }

        return $this->repository->delete($id);
    }

    /**
     * Enforces exactly one current academic year per campus.
     * Mirrors the syncRoles() principle: clear, then set, inside one transaction.
     */
    public function setCurrent(int $campusId, int $academicYearId): AcademicYear
    {
        $academicYear = $this->find($academicYearId);

        if ($academicYear->campus_id !== $campusId) {
            throw new InvalidArgumentException(
                'Academic year does not belong to the specified campus.'
            );
        }

        return DB::transaction(function () use ($campusId, $academicYearId) {
            $this->repository->clearCurrentForCampus($campusId);
            return $this->repository->markCurrent($academicYearId);
        });
    }

    protected function assertUniqueLabel(int $campusId, string $yearLabel): void
    {
        if ($this->repository->findByLabel($campusId, $yearLabel)) {
            throw new InvalidArgumentException(
                "Academic year [{$yearLabel}] already exists for this campus."
            );
        }
    }

    protected function assertValidDateRange($startDate, $endDate): void
    {
        if (strtotime((string) $startDate) >= strtotime((string) $endDate)) {
            throw new InvalidArgumentException('start_date must be before end_date.');
        }
    }
}
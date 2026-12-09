<?php
namespace App\Repositories\StaffMapping;

use Illuminate\Http\Request;

interface StaffSchoolMappingRepositoryInterface
{
    /**
     * Get staff-school mappings for a user, optionally filtered by status.
     *
     * @param int $userId
     * @param string|null $status
     * @return \Illuminate\Support\Collection|\Illuminate\Contracts\Pagination\LengthAwarePaginator|array
     */
    public function create(array $data );
    public function getByUserId(int $userId, ?string $status = 'active');
    public function getAll($request);
    public function getCampusMappingByUserId(int $userId, ?array $filters = []);
    public function getUserCampusMappingByCampusId(int $userId, ?int $campusId);
    public function getBySchoolId(Request $request);
    public function getByCampusId(Request $request);
    public function delete($id);
}



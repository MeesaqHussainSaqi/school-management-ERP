<?php
namespace App\Repositories\User;

use Illuminate\Http\Request;

interface UserRepositoryInterface
{
    public function create(array $data);
    public function findByEmail(string $email);
    public function GetAll(array $data);
    public function GetById($id);
    public function update(array $data);
    public function delete($user);
    public function GetBySchoolId(array $data);
    public function GetByCampusId(array $data);
    /**
     * Get user's staff mappings filtered by status (optional).
     */
    // public function getStaffMappingsByStatus(int $userId, ?string $status = null);
}
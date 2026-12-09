<?php
namespace App\Repositories\Campus;

use Illuminate\Http\Request;

interface CampusRepositoryInterface
{
    public function create(array $data);
    public function GetAll(array $data);
    public function GetById($id);
    public function update(array $data);
    public function delete($id);
    public function GetBySchoolId($schoolId);
}

<?php
namespace App\Repositories\Section;

use Illuminate\Http\Request;

interface SectionRepositoryInterface
{
    public function create(array $data);
    public function GetAll(array $data);
    public function GetById($id);
    public function update(array $data);
    public function delete($id);
    public function getByClassId($classId, array $data = []);
}

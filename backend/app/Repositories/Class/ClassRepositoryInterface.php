<?php
namespace App\Repositories\Class;

use Illuminate\Http\Request;

interface ClassRepositoryInterface
{
    public function create(array $data);
    public function GetByCampusId(array $data);
    public function GetById($id);
    public function update(array $data);
    public function delete($id);
}

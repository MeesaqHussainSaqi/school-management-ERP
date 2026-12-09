<?php
namespace App\Repositories\School;

use Illuminate\Http\Request;

interface SchoolRepositoryInterface
{
    public function create(array $data);
    public function GetAll(array $data);
    public function GetById($id);
    public function update(array $data);
    public function delete($id);
}


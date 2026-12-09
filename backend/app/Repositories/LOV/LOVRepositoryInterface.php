<?php
namespace App\Repositories\LOV;

use Illuminate\Http\Request;

interface LOVRepositoryInterface
{
    public function create(array $data, $modelName);
    public function GetAll();
    public function GetByModel($modelName, array $filters = []);
    public function update(array $data,$modelName);
    public function delete($id, $modelName);
}


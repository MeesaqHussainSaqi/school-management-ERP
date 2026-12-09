<?php

namespace App\Repositories\FeeStructure;

use App\Models\FeeStructure;
use Illuminate\Support\Collection;
interface FeeStructureRepositoryInterface
{
    public function create(array $data);
    // public function GetBySchoolId(array $data);
    public function GetByCampusId(array $data);
    public function getActiveFeeStructure(array $data): ?FeeStructure;
    public function GetByClassId(array $data);
    public function GetById($id);
    public function update(array $data);
    public function delete($id);
    public function addItem(array $data);
    public function updateItem(array $data);
    public function deleteItem($id);
    public function GetItemById($id);
    public function cloneStructure(int $sourceId, array $targetData);
}


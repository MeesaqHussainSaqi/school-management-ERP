<?php

namespace App\Repositories\FeeStructureItems;

use Illuminate\Support\Collection;

interface FeeStructureItemsRepositoryInterface
{
    public function create(array $data);
    public function GetById($id);
    public function update(array $data);
    public function delete($id);
    public function GetByStructureId($id);
    public function getDueStructureItems(int $feeStructureId, string $billingMonth): Collection;
}


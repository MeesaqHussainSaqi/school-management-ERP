<?php

namespace App\Repositories\FeeDiscount;

interface FeeDiscountRepositoryInterface
{
    public function create(array $data);
    public function GetBySchoolId(array $data);
    public function GetById($id);
    public function update(array $data);
    public function delete($id);
    public function GetByCode(int $schoolId, string $code);
    public function GetValidDiscounts(int $schoolId, ?int $campusId = null, ?int $feeTypeId = null);
}

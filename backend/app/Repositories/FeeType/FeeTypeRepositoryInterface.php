<?php

namespace App\Repositories\FeeType;

interface FeeTypeRepositoryInterface
{
    public function create(array $data);
    public function GetByCampusId(array $data);
    public function GetById($id);
    public function update(array $data);
    public function delete($id);
    public function GetByCode(int $schoolId, string $code);
}


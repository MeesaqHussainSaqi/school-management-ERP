<?php

namespace App\Repositories\Holiday;

interface HolidayRepositoryInterface
{
    public function create(array $data);
    public function GetAll($req);
    public function GetById($id);
    public function update(array $data);
    public function delete($id);
    public function getHolidaysByDateRange($campusId, $startDate, $endDate);
}


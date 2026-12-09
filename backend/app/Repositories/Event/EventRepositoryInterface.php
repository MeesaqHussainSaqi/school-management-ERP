<?php

namespace App\Repositories\Event;

interface EventRepositoryInterface
{
    public function create(array $data);
    public function GetAll($req);
    public function GetById($id);
    public function update(array $data);
    public function delete($id);
    public function getEventsByDateRange($campusId, $startDate, $endDate);
}


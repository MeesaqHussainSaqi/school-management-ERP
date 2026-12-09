<?php

namespace App\Services;

use App\Http\Resources\Event\EventResource;
use App\Models\CampusEvent;
use App\Repositories\Event\EventRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class EventService extends BaseService
{
    public function __construct(protected EventRepositoryInterface $eventRepository) {}

    public function create(array $data)
    {
        try {
            return $this->eventRepository->create($data);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetAll($req)
    {
        try {
            return $this->eventRepository->GetAll($req->all());
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetById($id)
    {
        try {
            $event = $this->eventRepository->GetById($id);
            if (!$event) {
                return null;
            }
            return $event;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function update(array $data)
    {
        try {
            $event = $this->eventRepository->update($data);
            if (!$event) {
                return null;
            }
            return $event;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function delete(array $data)
    {
        try {
            return $this->eventRepository->delete($data['id']);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function getEventsByDateRange($campusId, $startDate, $endDate)
    {
        try {
            return $this->eventRepository->getEventsByDateRange($campusId, $startDate, $endDate);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}

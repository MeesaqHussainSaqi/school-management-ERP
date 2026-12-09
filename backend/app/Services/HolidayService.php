<?php

namespace App\Services;

use App\Http\Resources\Holiday\HolidayResource;
use App\Models\Holiday;
use App\Repositories\Holiday\HolidayRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class HolidayService extends BaseService
{
    public function __construct(protected HolidayRepositoryInterface $holidayRepository) {}

    public function create(array $data)
    {
        try {
            $holiday = $this->holidayRepository->create($data);
            if (!$holiday) {
                return null;
            }
            return $holiday;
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
            return $this->holidayRepository->GetAll($req->all());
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
            $holiday = $this->holidayRepository->GetById($id);
            if (!$holiday) {
                return null;
            }
            return $holiday;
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
            $holiday = $this->holidayRepository->update($data);
            if (!$holiday) {
                return null;
            }
            return $holiday;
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
            return $this->holidayRepository->delete($data['id']);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function getHolidaysByDateRange($campusId, $startDate, $endDate)
    {
        try {
            return $this->holidayRepository->getHolidaysByDateRange($campusId, $startDate, $endDate);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}

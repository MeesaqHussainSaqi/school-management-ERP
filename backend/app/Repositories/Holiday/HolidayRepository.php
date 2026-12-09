<?php

namespace App\Repositories\Holiday;

use App\Models\Holiday;
use App\Repositories\BaseRepository;
use App\Repositories\Holiday\HolidayRepositoryInterface;
use Illuminate\Http\Request;

class HolidayRepository extends BaseRepository implements HolidayRepositoryInterface
{
    public function __construct(Holiday $holiday, Request $request)
    {
        $this->model = $holiday;
        $this->modelName = class_basename($this->model);
    }

    public function create(array $data)
    {
        try {
            return Holiday::create($data);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function GetAll($req)
    {
        try {
            $search = $req['search'] ?? null;
            $campusId = $req['campus_id'] ?? null;
            $holidayType = $req['holiday_type'] ?? null;
            $startDate = $req['start_date'] ?? null;
            $endDate = $req['end_date'] ?? null;

            parent::SetPaginationDetails($req);
            $this->query = $this->model->newQuery();
            
            // Filter by campus
            if (!empty($campusId)) {
                $this->query->where('campus_id', $campusId);
            }

            // Filter by holiday type
            if (!empty($holidayType)) {
                $this->query->where('holiday_type', $holidayType);
            }

            // Filter by date range
            if (!empty($startDate) && !empty($endDate)) {
                $this->query->dateRange($startDate, $endDate);
            }
            
            if (!empty($search)) {
                $this->query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }
            
            return parent::GetAll($req);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function GetById($id)
    {
        try {
            return parent::GetById($id);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function update(array $data)
    {
        try {
            return parent::update($data);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function delete($id)
    {
        try {
            return parent::delete($id);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function getHolidaysByDateRange($campusId, $startDate, $endDate)
    {
        try {
            return $this->model->newQuery()
                ->where('campus_id', $campusId)
                ->where('is_active', true)
                ->dateRange($startDate, $endDate)
                ->orderBy('start_date', 'asc')
                ->get();
        } catch (\Throwable $e) {
            throw $e;
        }
    }
}


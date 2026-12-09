<?php

namespace App\Services;

use App\Http\Resources\Event\EventResource;
use App\Http\Resources\Holiday\HolidayResource;
use App\Models\Holiday;
use App\Repositories\Event\EventRepositoryInterface;
use App\Repositories\Holiday\HolidayRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class CalendarService extends BaseService
{
    public function __construct(
        protected EventRepositoryInterface $eventService, 
        protected HolidayRepositoryInterface $holidayService,
        ) {}

    public function getCalendarData(array $data)
    {
        try {
            // Fetch events
            $events = $this->eventService->getEventsByDateRange(
                $data['campus_id'],
                $data['start_date'],
                $data['end_date']
            );

            // Fetch holidays
            $holidays = $this->holidayService->getHolidaysByDateRange(
                $data['campus_id'],
                $data['start_date'],
                $data['end_date']
            );

            // Transform resources
            $eventsTransformed = EventResource::collection($events)->resolve();
            $holidaysTransformed = HolidayResource::collection($holidays)->resolve();

            // Combine and add a type identifier
            $calendarData = array_merge(
                array_map(function ($event) {
                    $event['type'] = 'event';
                    return $event;
                }, $eventsTransformed),
                array_map(function ($holiday) {
                    $holiday['type'] = 'holiday';
                    $holiday['eventType'] = 'holiday'; // For frontend compatibility
                    return $holiday;
                }, $holidaysTransformed)
            );

            return $calendarData;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}

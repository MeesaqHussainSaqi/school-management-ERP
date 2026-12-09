<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CalendarService;
use App\Services\EventService;
use App\Services\HolidayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CalendarController extends Controller
{
    public function __construct(protected CalendarService $calendarService) {}

    /**
     * Get both events and holidays for calendar display
     */
    public function getCalendarData(Request $request)
    {
        try {
            $validated = $request->validate([
                'campus_id' => 'required|integer|exists:campuses,id',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);
            
            $result = $this->calendarService->getCalendarData($validated);
            return response()->json($this->SetListResponse($result));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}

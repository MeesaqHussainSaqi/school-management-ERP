<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Http\Resources\Event\EventResource;
use App\Services\EventService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EventController extends Controller
{
    public function __construct(protected EventService $eventService) {}

    public function create(EventRequest $request)
    {
        try {
            $event = $this->eventService->create($request->validated());
            return  response()->json($this->SetCreateResponse(new EventResource($event)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetAll(Request $req)
    {
        try {
            $result = $this->eventService->GetAll($req);
            $events = $result['data'];
            $meta = $result['meta'];
            return response()->json($this->SetGridResponse(EventResource::collection($events), $meta));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function GetById(EventRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->eventService->GetById($validated['id']);
            if (!$result) {
                return response()->json($this->SetNotFoundResponse());
            }
            return response()->json($this->SetSingleResponse(new EventResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function update(EventRequest $request)
    {
        try {
            $result = $this->eventService->update($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedUpdateResponse());
            }
            return response()->json($this->SetUpdateResponse(new EventResource($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function delete(EventRequest $request)
    {
        try {
            $result = $this->eventService->delete($request->validated());
            if (!$result) {
                return response()->json($this->SetFailedDeleteResponse());
            }
            return response()->json($this->SetDeleteResponse());
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }

    public function getByDateRange(Request $request)
    {
        try {
            $validated = $request->validate([
                'campus_id' => 'required|integer|exists:campuses,id',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);

            $result = $this->eventService->getEventsByDateRange(
                $validated['campus_id'],
                $validated['start_date'],
                $validated['end_date']
            );
            
            return response()->json($this->SetListResponse(EventResource::collection($result)));
        } catch (\Throwable $e) {
            return response()->json($this->SetServerErrorResponse());
        }
    }
}

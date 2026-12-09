<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class EventRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return match (true) {
            $this->isMethod('POST') => $this->createRules(),
            $this->isMethod('PUT'), $this->isMethod('PATCH') => $this->updateRules(),
            $this->isMethod('DELETE') => $this->deleteRules(),
            $this->isMethod('GET') && $this->is('api/events/*') => $this->getByIdRules(),
            default => [],
        };
    }

    protected function createRules(): array
    {
        return [
            'campus_id' => 'required|integer|exists:campuses,id',
            'academic_year' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'event_type' => 'required|in:celebration,parents_day,meeting,sports,exam,workshop,other',
            'is_all_day' => 'nullable|boolean',
            'color_code' => 'nullable|string|max:50',
            'applies_to_classes' => 'nullable|array',
            'applies_to_classes.*' => 'integer|exists:classes,id',
            'applies_to_all' => 'nullable|boolean',
            'is_recurring' => 'nullable|boolean',
            'recurring_type' => 'nullable|in:daily,weekly,monthly,yearly',
            'recurring_interval' => 'nullable|integer|min:1',
            'recurring_end_date' => 'nullable|date|after:start_date',
            'is_active' => 'nullable|boolean',
            'remarks' => 'nullable|string',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'id' => 'required|integer|exists:campus_events,id',
            'campus_id' => 'required|integer|exists:campuses,id',
            'academic_year' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'event_type' => 'required|in:celebration,parents_day,meeting,sports,exam,workshop,other',
            'is_all_day' => 'nullable|boolean',
            'color_code' => 'nullable|string|max:50',
            'applies_to_classes' => 'nullable|array',
            'applies_to_classes.*' => 'integer|exists:classes,id',
            'applies_to_all' => 'nullable|boolean',
            'is_recurring' => 'nullable|boolean',
            'recurring_type' => 'nullable|in:daily,weekly,monthly,yearly',
            'recurring_interval' => 'nullable|integer|min:1',
            'recurring_end_date' => 'nullable|date|after:start_date',
            'is_active' => 'nullable|boolean',
            'remarks' => 'nullable|string',
        ];
    }

    protected function deleteRules(): array
    {
        return [
            'id' => 'required|integer|exists:campus_events,id',
        ];
    }

    protected function getByIdRules(): array
    {
        return [
            'id' => 'required|integer|exists:campus_events,id',
        ];
    }
}


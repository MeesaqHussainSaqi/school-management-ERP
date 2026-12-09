<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class HolidayRequest extends BaseRequest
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
            $this->isMethod('GET') && $this->is('api/holidays/*') => $this->getByIdRules(),
            default => [],
        };
    }

    protected function createRules(): array
    {
        return [
            'campus_id' => 'required|integer|exists:campuses,id',
            'academic_year' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'holiday_type' => 'required|in:national,school,optional,weekend,exam',
            'description' => 'nullable|string',
            'is_recurring' => 'nullable|boolean',
            'applies_to_classes' => 'nullable|array',
            'applies_to_classes.*' => 'integer|exists:classes,id',
            'applies_to_all' => 'nullable|boolean',
            'color_code' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
            'remarks' => 'nullable|string',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'id' => 'required|integer|exists:holidays,id',
            'campus_id' => 'required|integer|exists:campuses,id',
            'academic_year' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'holiday_type' => 'required|in:national,school,optional,weekend,exam',
            'description' => 'nullable|string',
            'is_recurring' => 'nullable|boolean',
            'applies_to_classes' => 'nullable|array',
            'applies_to_classes.*' => 'integer|exists:classes,id',
            'applies_to_all' => 'nullable|boolean',
            'color_code' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
            'remarks' => 'nullable|string',
        ];
    }

    protected function deleteRules(): array
    {
        return [
            'id' => 'required|integer|exists:holidays,id',
        ];
    }

    protected function getByIdRules(): array
    {
        return [
            'id' => 'required|integer|exists:holidays,id',
        ];
    }
}


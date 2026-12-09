<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CampusRequest extends BaseRequest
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
            $this->isMethod('GET') => $this->getRules(),
            default => [],
        };
    }

    protected function createRules(): array
    {
        return [
            'school_id' => 'required|integer|exists:schools,id',
            'name' => 'required|string|max:255',
            'campus_code' => 'required|string|max:50|unique:campuses,campus_code',
            'campus_type' => 'nullable|string|in:primary,secondary,college',
            'is_main_campus' => 'boolean',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city_id' => 'nullable|integer|max:100',
            'province_id' => 'nullable|integer|max:100',
            'country_id' => 'nullable|integer|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'classroom_count' => 'nullable|integer|min:0',
            'established_date' => 'nullable|date',
            'time_zone' => 'required|string',
            'date_format' => 'required|in:DD/MM/YY,MM/DD/YY,YY/MM/DD',
            'status' => 'required|in:active,inactive,under_construction,suspended,closed',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'id' => 'required|integer|exists:campuses,id',
            'school_id' => 'required|integer|exists:schools,id',
            'name' => 'required|string|max:255',
            'campus_code' => 'required|string|max:50|unique:campuses,campus_code,' . $this->id,
            'campus_type' => 'nullable|string|in:primary,secondary,college',
            'is_main_campus' => 'boolean',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city_id' => 'nullable|integer|max:100',
            'province_id' => 'nullable|integer|max:100',
            'country_id' => 'nullable|integer|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'classroom_count' => 'nullable|integer|min:0',
            'established_date' => 'nullable|date',
            'time_zone' => 'required|string',
            'date_format' => 'required|in:DD/MM/YY,MM/DD/YY,YY/MM/DD',
            'status' => 'required|in:active,inactive,under_construction,suspended,closed',
        ];
    }

    protected function deleteRules(): array
    {
        return [
            'id' => 'required|integer|exists:campuses,id',
        ];
    }

    protected function getRules(): array
    {
        return [
            'id' => 'required|integer|exists:campuses,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Campus name is required',
            'campus_code.required' => 'Campus code is required',
            'campus_code.unique' => 'This campus code is already taken',
            'school_id.required' => 'School ID is required',
            'school_id.exists' => 'The selected school does not exist',
            'status.in' => 'Status must be active, inactive, under_construction, suspended, or closed',
            'email.email' => 'Please provide a valid email address',
            'latitude.between' => 'Latitude must be between -90 and 90',
            'longitude.between' => 'Longitude must be between -180 and 180',
        ];
    }
}

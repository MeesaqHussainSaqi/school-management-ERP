<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SchoolRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return match (true) {
            // $this->isMethod('POST') => $this->createRules(),
            $this->isMethod('POST') && ($this->routeIs('schools.create') || $this->is('api/schools/create')) => $this->createRules(),
            $this->isMethod('POST') && ($this->routeIs('schools.index') || $this->is('api/schools'))   => $this->getAllRules(),
            $this->isMethod('PUT'), $this->isMethod('PATCH') => $this->updateRules(),
            $this->isMethod('DELETE') => $this->deleteRules(),
            $this->isMethod('GET') => $this->getRules(),
            default => [],
        };
    }

    protected function createRules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'school_code' => 'required|string|max:50|unique:schools,school_code',
            'country_id' => 'required|integer|exists:lov_countries,id',
            // 'school_type' => 'nullable|string|in:primary,secondary,college',
            'registration_number' => 'nullable|string|max:100',
            'established_date' => 'nullable|date',
            'logo' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'central_email' => 'nullable|email|max:255',
            'central_phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,in_progress,sealed,terminated',
            'settings' => 'nullable|array',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'id' => 'required|integer|exists:schools,id',
            'name' => 'required|string|max:255',
            'school_code' => 'required|string|max:50|unique:schools,school_code,' . $this->id,
            'country_id' => 'required|integer|exists:lov_countries,id',
            // 'school_type' => 'nullable|string|in:primary,secondary,college',
            'registration_number' => 'nullable|string|max:100',
            'established_date' => 'nullable|date',
            'logo' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'central_email' => 'nullable|email|max:255',
            'central_phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,in_progress,sealed,terminated',
            'settings' => 'nullable|array',
        ];
    }

    protected function getAllRules(): array
    {
        return [
            // 'user_id' => 'nullable|integer|exists:users,id',
            'search' => 'nullable|string|max:255',
            'query' => 'nullable|string|max:255',
            'filters.status' => 'nullable|string|in:active,inactive,in_progress,sealed,terminated',
            'filters.country_id' => 'nullable|integer',
            // 'filters.school_type' => 'nullable|string|in:primary,secondary,college',
            'page_index' => 'nullable|integer|min:1',
            'page_size' => 'nullable|integer|min:1',
            'sort.order_by' => 'nullable|string',
            'sort.order_direction' => 'nullable|string|in:asc,desc',
            'campus_status' => 'nullable|string',
        ];
    }

    protected function deleteRules(): array
    {
        return [
            'id' => 'required|integer|exists:schools,id',
        ];
    }

    protected function getRules(): array
    {
        return [
            'id' => 'required|integer|exists:schools,id',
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
            'name.required' => 'School name is required',
            'school_code.required' => 'School code is required',
            'school_code.unique' => 'This school code is already taken',
            'status.in' => 'Status must be active, inactive, in_progress, sealed, or terminated',
            'school_type.in' => 'School type must be primary, secondary, or college',
            'central_email.email' => 'Please provide a valid email address',
            'website.url' => 'Please provide a valid website URL',
        ];
    }
}


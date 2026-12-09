<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;
class StaffSchoolMappingRequest extends BaseRequest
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
   
            $this->isMethod('DELETE') => $this->deleteRules(),
            default => [],
        };
    }

    protected function createRules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'school_id' => 'required|int',
            'campus_id' => 'required|int',
            'designation_id' => 'required|int',
            'employment_type' => 'nullable|in:full_time,part_time,contract',
            'started_at' => 'nullable|date',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'personal_email' => 'required|email|unique:users,personal_email',
            'school_email' => 'nullable|email|unique:staff_school_mappings,school_email',
            // other create-specific rules
        ];
    }

    protected function updateRules(): array
    {
         $id = $this->route('id') ?? $this->id;

        return [
            'id' => 'required|integer|exists:users,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'personal_email' => ['required', 'email', Rule::unique('users', 'personal_email')->ignore($id)],
            'user_type_id' => 'required|int',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ];
    }

    protected function deleteRules(): array
    {
        return [
            'id' => 'required|integer|exists:staff_school_mappings,id',
        ];
    }

    /**
     * Validation rules for GetAll requests (POST /api/users)
     */
    protected function getAllRules(): array
    {
        return [
            'search' => 'nullable|string|max:255',
            'query' => 'nullable|string|max:255',
            'filters.status' => 'nullable|string|in:active,inactive',
            'filters.is_superadmin' => 'nullable|boolean',
            'filters.school_id' => 'nullable|integer|exists:schools,id',
            'filters.campus_id' => 'nullable|integer|exists:campuses,id',
            'filters.designation_id' => 'nullable|integer',
            'filters.employment_type' => 'nullable|string|in:full_time,part_time,contract',
            'page_index' => 'nullable|integer|min:1',
            'page_size' => 'nullable|integer|min:1',
            'sort.order_by' => 'nullable|string',
            'sort.order_direction' => 'nullable|string|in:asc,desc',
            'school_id' => 'nullable|integer|exists:schools,id',
            'campus_id' => 'nullable|integer|exists:campuses,id'
        ];
    }

    /**
     * Validation rules for GET requests (getById, getBySchoolId, getByCampusId)
     */
    protected function getRules(): array
    {
        // Check if we're getting by ID, school_id, or campus_id
        if ($this->route('id')) {
            return [
                'id' => 'required|integer|exists:users,id',
            ];
        }
        
        // If school_id is in query string
        if ($this->has('school_id')) {
            return [
                'school_id' => 'required|integer|exists:schools,id',
                'search' => 'nullable|string|max:255',
                'page_size' => 'nullable|integer|min:1|max:100',
                'page' => 'nullable|integer|min:1',
                'order_by' => 'nullable|string',
                'order_direction' => 'nullable|in:asc,desc',
            ];
        }
        
        // If campus_id is in query string
        if ($this->has('campus_id')) {
            return [
                'campus_id' => 'required|integer|exists:campuses,id',
                'search' => 'nullable|string|max:255',
                'page_size' => 'nullable|integer|min:1|max:100',
                'page' => 'nullable|integer|min:1',
                'order_by' => 'nullable|string',
                'order_direction' => 'nullable|in:asc,desc',
            ];
        }
        
        return [
            'id' => 'required|integer|exists:users,id',
        ];
    }
}

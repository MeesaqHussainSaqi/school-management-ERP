<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class SubjectRequest extends BaseRequest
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
     */
    public function rules(): array
    {
        return match (true) {
            $this->isMethod('POST') && $this->is('api/subjects/create') => $this->createRules(),
            $this->isMethod('PUT'), $this->isMethod('PATCH') => $this->updateRules(),
            default => [],
        };
    }

    /**
     * Validation rules for creating a subject
     */
    protected function createRules(): array
    {
        return [
            'campus_id' => 'required|exists:campuses,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:subjects,code',
            'description' => 'nullable|string',
            'type' => 'required|in:core,elective,co_curricular',
            'category' => 'nullable|string|max:100',
            'total_marks' => 'required|integer|min:0|max:1000',
            'passing_marks' => 'required|integer|min:0|max:1000',
            'credit_hours' => 'nullable|numeric|min:0|max:10',
            'is_active' => 'nullable|boolean',
            'remarks' => 'nullable|string',
        ];
    }

    /**
     * Validation rules for updating a subject
     */
    protected function updateRules(): array
    {
        $subjectId = $this->input('id');
        
        return [
            'id' => 'required|exists:subjects,id',
            'campus_id' => 'sometimes|required|exists:campuses,id',
            'name' => 'sometimes|required|string|max:255',
            'code' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('subjects', 'code')->ignore($subjectId)
            ],
            'description' => 'nullable|string',
            'type' => 'sometimes|required|in:core,elective,co_curricular',
            'category' => 'nullable|string|max:100',
            'total_marks' => 'sometimes|required|integer|min:0|max:1000',
            'passing_marks' => 'sometimes|required|integer|min:0|max:1000',
            'credit_hours' => 'nullable|numeric|min:0|max:10',
            'is_active' => 'nullable|boolean',
            'remarks' => 'nullable|string',
        ];
    }
}


<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SectionRequest extends BaseRequest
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
            $this->isMethod('GET') && $this->is('api/classes/sections') => $this->getByClassIdRules(),
            $this->isMethod('GET') && $this->is('api/classes/sections/*') => $this->getByIdRules(),
            default => [],
        };
    }

    protected function createRules(): array
    {
        return [
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'required|integer|exists:campuses,id',
            'class_id' => 'required|integer|exists:classes,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'nullable|integer|min:1',
            'class_teacher_id' => 'nullable|integer|exists:users,id',
            'status' => 'required|in:active,inactive',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'id' => 'required|integer|exists:sections,id',
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'required|integer|exists:campuses,id',
            'class_id' => 'required|integer|exists:classes,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'nullable|integer|min:1',
            'class_teacher_id' => 'nullable|integer|exists:users,id',
            'status' => 'required|in:active,inactive',
        ];
    }

    protected function deleteRules(): array
    {
        return [
            'id' => 'required|integer|exists:sections,id',
        ];
    }

    protected function getByClassIdRules(): array
    {
        return [
            'class_id' => 'required|integer|exists:classes,id',
            'campus_id' => 'nullable|integer|exists:campuses,id',
            'search' => 'nullable|string|max:255',
            'page_size' => 'nullable|integer|min:1|max:100',
        ];
    }

    protected function getByIdRules(): array
    {
        return [
            'id' => 'required|integer|exists:sections,id',
        ];
    }
}

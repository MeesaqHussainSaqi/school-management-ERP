<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ClassRequest extends BaseRequest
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
            $this->isMethod('POST') && $this->is('api/classes/create') => $this->createRules(),
            $this->isMethod('POST') && $this->is('api/classes') => $this->getByCampusIdRules(),
            $this->isMethod('PUT'), $this->isMethod('PATCH') => $this->updateRules(),
            $this->isMethod('DELETE') => $this->deleteRules(),
            $this->isMethod('GET') && $this->is('api/classes/*') => $this->getByIdRules(),
            default => [],
        };
    }

    protected function createRules(): array
    {
        return [
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'required|integer|exists:campuses,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'academic_year' => 'required|string|max:50',
            // 'status' => 'required|in:active,inactive',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'id' => 'required|integer|exists:classes,id',
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'required|integer|exists:campuses,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'academic_year' => 'required|string|max:50',
            'status' => 'required|in:active,inactive',
        ];
    }

    protected function deleteRules(): array
    {
        return [
            'id' => 'required|integer|exists:classes,id',
        ];
    }

    protected function getByCampusIdRules(): array
    {
        return [
            'campus_id' => 'required|integer|exists:campuses,id',
            'search' => 'nullable|string|max:255',
        ];
    }

    protected function getByIdRules(): array
    {
        return [
            'id' => 'required|integer|exists:classes,id',
        ];
    }
}

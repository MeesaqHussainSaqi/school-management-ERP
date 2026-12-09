<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ClassTemplateRequest extends BaseRequest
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
            $this->isMethod('POST') && $this->is('api/class-template/copy') => $this->CopyRules(),
            $this->isMethod('GET') && $this->is('api/class-template') => $this->getAllRules(),
            default => [],
        };
    }

    protected function CopyRules(): array
    {
        return [
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'required|integer|exists:campuses,id',
            'academic_year' => 'required|string|max:50',
            'data' => 'required|array',
            'data.*.no_of_sections' => 'required|integer|min:1|max:3',
            'data.*.name' => 'required|string|max:255',
            'data.*.description' => 'nullable|string',
        ];
    }

    protected function getAllRules(): array
    {
        return [
            'campus_type' => 'required|string|in:Primary,Middle,Secondary,High Secondary',
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Models\AcademicYear;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

class AcademicYearRequest extends BaseRequest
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
            $this->isMethod('POST') && $this->is('api/academic-years/create') => $this->createRules(),
            $this->isMethod('POST') && $this->is('api/academic-year/by-school') => $this->getBySchoolIdRules(),
            $this->isMethod('POST') && $this->is('api/academic-year/by-campus') => $this->getByCampusIdRules(),
            $this->isMethod('POST') && $this->is('api/academic-year/current') => $this->getCurrentRules(),
            $this->isMethod('POST') && $this->is('api/academic-year/*/set-current') => $this->setCurrentRules(),
            $this->isMethod('PUT'), $this->isMethod('PATCH') => $this->updateRules(),
            $this->isMethod('DELETE') => $this->deleteRules(),
            $this->isMethod('GET') && $this->is('api/academic-year/*') => $this->getByIdRules(),
            default => [],
        };
    }

    protected function createRules(): array
    {
        Log::info(['Validating academic year creation request with data: ' => $this->all()]);
        return [
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'required|integer|exists:campuses,id',
            'year_label' => 'required|string|max:20',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'nullable|in:' . implode(',', AcademicYear::STATUSES),
            'remarks' => 'nullable|string',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'id' => 'required|integer|exists:academic_years,id',
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'required|integer|exists:campuses,id',
            'year_label' => 'required|string|max:20',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:' . implode(',', AcademicYear::STATUSES),
            'remarks' => 'nullable|string',
        ];
    }

    protected function deleteRules(): array
    {
        return [
            'id' => 'required|integer|exists:academic_years,id',
        ];
    }

    protected function getBySchoolIdRules(): array
    {
        return [
            'school_id' => 'required|integer|exists:schools,id',
            'search' => 'nullable|string|max:255',
            'status' => 'nullable|in:' . implode(',', AcademicYear::STATUSES),
            'page_size' => 'nullable|integer|min:1|max:100',
            'page_index' => 'nullable|integer|min:1',
            'sort' => 'nullable|array',
            'sort.order_by' => 'nullable|string',
            'sort.order_direction' => 'nullable|in:asc,desc',
        ];
    }

    protected function getByCampusIdRules(): array
    {
        return [
            'campus_id' => 'required|integer|exists:campuses,id',
            'search' => 'nullable|string|max:255',
            'filters.status' => 'nullable|in:' . implode(',', AcademicYear::STATUSES),
            'page_size' => 'nullable|integer|max:100',
            'page_index' => 'nullable|integer|min:1',
            'sort' => 'nullable|array',
            'sort.order_by' => 'nullable|string',
            'sort.order_direction' => 'nullable|in:asc,desc',
        ];
    }

    protected function getCurrentRules(): array
    {
        return [
            'campus_id' => 'required|integer|exists:campuses,id',
        ];
    }

    protected function setCurrentRules(): array
    {
        return [
            'campus_id' => 'required|integer|exists:campuses,id',
        ];
    }

    protected function getByIdRules(): array
    {
        return [
            'id' => 'required|integer|exists:academic_years,id',
        ];
    }
}
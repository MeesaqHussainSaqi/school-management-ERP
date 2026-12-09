<?php

namespace App\Http\Requests;

use App\Models\FeeType;

class FeeTypeRequest extends BaseRequest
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
            $this->isMethod('POST') && $this->is('api/fee-types/create') => $this->createRules(),
            $this->isMethod('POST') && $this->is('api/fee-types') => $this->getByCampusIdRules(),
            $this->isMethod('PUT'), $this->isMethod('PATCH') => $this->updateRules(),
            $this->isMethod('DELETE') => $this->deleteRules(),
            $this->isMethod('GET') && $this->is('api/fee-types/*') => $this->getByIdRules(),
            default => [],
        };
    }

    protected function createRules(): array
    {
        return [
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'required|integer|exists:campuses,id',
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:20|unique:fee_types,code,NULL,id,school_id,' . $this->input('school_id'),
            'category_id' => 'required|integer',
            'description' => 'nullable|string',
            'is_refundable' => 'nullable|boolean',
            'is_optional' => 'nullable|boolean',
            'is_prorated' => 'nullable|boolean',
            'gl_account_code' => 'nullable|string|max:50',
            'display_order' => 'nullable|integer|min:0',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_types,id',
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'required|integer|exists:campuses,id',
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:20',
            'category_id' => 'required|integer',
            'description' => 'nullable|string',
            'is_refundable' => 'nullable|boolean',
            'is_optional' => 'nullable|boolean',
            'is_prorated' => 'nullable|boolean',
            'gl_account_code' => 'nullable|string|max:50',
            'display_order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
        ];
    }

    protected function deleteRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_types,id',
        ];
    }

    protected function getByCampusIdRules(): array
    {
        return [
            'campus_id' => 'required|integer|exists:schools,id',
            'search' => 'nullable|string|max:255',
            'category_id' => 'nullable|integer',
            'status' => 'nullable|in:active,inactive',
            'page_size' => 'nullable|integer|min:1|max:100',
            'page_index' => 'nullable|integer|min:1',
            'sort' => 'nullable|array',
            'sort.order_by' => 'nullable|string',
            'sort.order_direction' => 'nullable|in:asc,desc',
        ];
    }

    protected function getByIdRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_types,id',
        ];
    }
}



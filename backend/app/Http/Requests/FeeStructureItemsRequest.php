<?php

namespace App\Http\Requests;

use App\Models\FeeStructure;
use App\Models\FeeStructureItem;

class FeeStructureItemsRequest extends BaseRequest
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
            $this->isMethod('POST') && $this->is('api/fee-structure/items/create') => $this->createRules(),
            $this->isMethod('PUT') && $this->is('api/fee-structure/items') => $this->updateRules(),
            $this->isMethod('GET') && $this->is('api/fee-structure/items/*') => $this->getByIdRules(),
            $this->isMethod('GET') && $this->is('api/fee-structure/structure-items/*') => $this->getByStructureIdRules(),
            $this->isMethod('PUT'), $this->isMethod('PATCH') => $this->updateRules(),
            $this->isMethod('DELETE') => $this->deleteRules(),
            default => [],
        };
    }
    protected function getByIdRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_structure_items,id',
        ];
    }
    protected function getByStructureIdRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_structure_items,fee_structure_id',
        ];
    }
    protected function createRules(): array
    {
        return [
            'fee_structure_id' => 'required|integer|exists:fee_structures,id',
            'fee_type_id' => 'required|integer|exists:fee_types,id',
            'late_fee_rule_id' => 'nullable|integer|exists:late_fee_rules,id',
            'amount' => 'required|numeric|min:0',
            'billing_cycle' => 'required|in:' . implode(',', FeeStructureItem::BILLING_CYCLES),
            'due_day' => 'nullable|integer|min:1|max:31',
            'due_months' => 'nullable|array',
            'is_mandatory' => 'nullable|boolean',

            'late_fee_grace_days' => 'nullable|integer|min:0',
            'proration_rule' => 'nullable|in:' . implode(',', FeeStructureItem::PRORATION_RULES),
            'min_payment_percentage' => 'nullable|numeric|min:0|max:100',
            'prorate' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:0',
            ];
    }
    protected function updateRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_structure_items,id',
            'fee_type_id' => 'required|integer|exists:fee_types,id',
            'amount' => 'required|numeric|min:0',
            'billing_cycle' => 'required|in:' . implode(',', FeeStructureItem::BILLING_CYCLES),
            'due_day' => 'nullable|integer|min:1|max:31',
            'is_mandatory' => 'nullable|boolean',
            'late_fee_grace_days' => 'nullable|integer|min:0',
            'proration_rule' => 'nullable|in:' . implode(',', FeeStructureItem::PRORATION_RULES),
            'min_payment_percentage' => 'nullable|numeric|min:0|max:100',
            'prorate' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
        ];
    }
    protected function deleteRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_structure_items,id',
            ];
    }
    protected function cloneRules(): array
    {
        return [
            'source_id' => 'required|integer|exists:fee_structures,id',
            'school_id' => 'nullable|integer|exists:schools,id',
            'campus_id' => 'nullable|integer|exists:campuses,id',
            'class_id' => 'nullable|integer|exists:classes,id',
            'academic_year' => 'required|string|max:20',
            'name' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'effective_from' => 'required|date',
            'effective_to' => 'required|date|after_or_equal:effective_from',
        ];
    }
    }


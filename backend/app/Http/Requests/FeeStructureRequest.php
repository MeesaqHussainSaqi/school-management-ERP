<?php

namespace App\Http\Requests;

use App\Models\FeeStructure;
use App\Models\FeeStructureItem;

class FeeStructureRequest extends BaseRequest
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
            $this->isMethod('POST') && $this->is('api/fee-structure/create') => $this->createRules(),
            $this->isMethod('POST') && $this->is('api/fee-structure/clone') => $this->cloneRules(),
            $this->isMethod('POST') && $this->is('api/fee-structure/by-school') => $this->getBySchoolIdRules(),
            $this->isMethod('POST') && $this->is('api/fee-structure/by-campus') => $this->getByCampusIdRules(),
            $this->isMethod('POST') && $this->is('api/fee-structure/by-class') => $this->getByClassIdRules(),
            $this->isMethod('POST') && $this->is('api/fee-structure/items/create') => $this->createItemRules(),
            $this->isMethod('PUT') && $this->is('api/fee-structure/items') => $this->updateItemRules(),
            $this->isMethod('DELETE') && $this->is('api/fee-structure/items/*') => $this->deleteItemRules(),
            $this->isMethod('GET') && $this->is('api/fee-structure/items/*') => $this->getItemByIdRules(),
            $this->isMethod('PUT'), $this->isMethod('PATCH') => $this->updateRules(),
            $this->isMethod('DELETE') => $this->deleteRules(),
            $this->isMethod('GET') && $this->is('api/fee-structure/*') => $this->getByIdRules(),
            default => [],
        };
    }

    protected function createRules(): array
    {
        return [
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'required|integer|exists:campuses,id',
            'class_id' => 'required|integer|exists:classes,id',
            'academic_year' => 'required|string|max:20',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'effective_from' => 'required|date',
            'effective_to' => 'required|date|after_or_equal:effective_from',
            // Optional: Create with items
            'items' => 'nullable|array',
            'items.*.fee_type_id' => 'required_with:items|integer|exists:fee_types,id',
            'items.*.amount' => 'required_with:items|numeric|min:0',
            'items.*.billing_cycle' => 'required_with:items|in:' . implode(',', FeeStructureItem::BILLING_CYCLES),
            'items.*.due_day' => 'nullable|integer|min:1|max:31',
            'items.*.due_months' => 'nullable|array',
            'items.*.due_months.*' => 'integer|min:1|max:12',
            'items.*.is_mandatory' => 'nullable|boolean',
            'items.*.late_fee_type' => 'nullable|in:' . implode(',', FeeStructureItem::LATE_FEE_TYPES),
            'items.*.late_fee_value' => 'nullable|numeric|min:0',
            'items.*.late_fee_grace_days' => 'nullable|integer|min:0',
            'items.*.max_late_fee' => 'nullable|numeric|min:0',
            'items.*.proration_rule' => 'nullable|in:' . implode(',', FeeStructureItem::PRORATION_RULES),
            'items.*.min_payment_percentage' => 'nullable|numeric|min:0|max:100',
            'items.*.allow_partial_payment' => 'nullable|boolean',
            'items.*.display_order' => 'nullable|integer|min:0',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_structures,id',
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'required|integer|exists:campuses,id',
            'class_id' => 'required|integer|exists:classes,id',
            'academic_year' => 'required|string|max:20',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'effective_from' => 'required|date',
            'effective_to' => 'required|date|after_or_equal:effective_from',
            'status' => 'required|in:' . implode(',', FeeStructure::STATUSES),
            // Optional: Update items
            'items' => 'nullable|array',
            'items.*.id' => 'nullable|integer|exists:fee_structure_items,id',
            'items.*.fee_type_id' => 'required_with:items|integer|exists:fee_types,id',
            'items.*.amount' => 'required_with:items|numeric|min:0',
            'items.*.billing_cycle' => 'required_with:items|in:' . implode(',', FeeStructureItem::BILLING_CYCLES),
            'items.*.due_day' => 'nullable|integer|min:1|max:31',
            'items.*.due_months' => 'nullable|array',
            'items.*.due_months.*' => 'integer|min:1|max:12',
            'items.*.is_mandatory' => 'nullable|boolean',
            'items.*.late_fee_type' => 'nullable|in:' . implode(',', FeeStructureItem::LATE_FEE_TYPES),
            'items.*.late_fee_value' => 'nullable|numeric|min:0',
            'items.*.late_fee_grace_days' => 'nullable|integer|min:0',
            'items.*.max_late_fee' => 'nullable|numeric|min:0',
            'items.*.proration_rule' => 'nullable|in:' . implode(',', FeeStructureItem::PRORATION_RULES),
            'items.*.min_payment_percentage' => 'nullable|numeric|min:0|max:100',
            'items.*.allow_partial_payment' => 'nullable|boolean',
            'items.*.display_order' => 'nullable|integer|min:0',
            'items.*.status' => 'nullable|in:active,inactive',
        ];
    }

    protected function deleteRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_structures,id',
        ];
    }

    protected function getBySchoolIdRules(): array
    {
        return [
            'school_id' => 'required|integer|exists:schools,id',
            'search' => 'nullable|string|max:255',
            'academic_year' => 'nullable|string|max:20',
            'status' => 'nullable|in:' . implode(',', FeeStructure::STATUSES),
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
            'class_id' => 'nullable|integer|exists:classes,id',
            'search' => 'nullable|string|max:255',
            'academic_year' => 'nullable|string|max:20',
            'filters.status' => 'nullable|in:' . implode(',', FeeStructure::STATUSES),
            'page_size' => 'nullable|integer|max:100',
            'page_index' => 'nullable|integer|min:1',
            'sort' => 'nullable|array',
            'sort.order_by' => 'nullable|string',
            'sort.order_direction' => 'nullable|in:asc,desc',
        ];
    }

    protected function getByClassIdRules(): array
    {
        return [
            'class_id' => 'required|integer|exists:classes,id',
            'academic_year' => 'nullable|string|max:20',
            'status' => 'nullable|in:' . implode(',', FeeStructure::STATUSES),
        ];
    }

    protected function getByIdRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_structures,id',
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

    protected function createItemRules(): array
    {
        return [
            'fee_structure_id' => 'required|integer|exists:fee_structures,id',
            'fee_type_id' => 'required|integer|exists:fee_types,id',
            'amount' => 'required|numeric|min:0',
            'billing_cycle' => 'required|in:' . implode(',', FeeStructureItem::BILLING_CYCLES),
            'due_day' => 'nullable|integer|min:1|max:31',
            'due_months' => 'nullable|array',
            'due_months.*' => 'integer|min:1|max:12',
            'is_mandatory' => 'nullable|boolean',
            'late_fee_type' => 'nullable|in:' . implode(',', FeeStructureItem::LATE_FEE_TYPES),
            'late_fee_value' => 'nullable|numeric|min:0',
            'late_fee_grace_days' => 'nullable|integer|min:0',
            'max_late_fee' => 'nullable|numeric|min:0',
            'proration_rule' => 'nullable|in:' . implode(',', FeeStructureItem::PRORATION_RULES),
            'min_payment_percentage' => 'nullable|numeric|min:0|max:100',
            'allow_partial_payment' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:0',
        ];
    }

    protected function updateItemRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_structure_items,id',
            'fee_type_id' => 'required|integer|exists:fee_types,id',
            'amount' => 'required|numeric|min:0',
            'billing_cycle' => 'required|in:' . implode(',', FeeStructureItem::BILLING_CYCLES),
            'due_day' => 'nullable|integer|min:1|max:31',
            'due_months' => 'nullable|array',
            'due_months.*' => 'integer|min:1|max:12',
            'is_mandatory' => 'nullable|boolean',
            'late_fee_type' => 'nullable|in:' . implode(',', FeeStructureItem::LATE_FEE_TYPES),
            'late_fee_value' => 'nullable|numeric|min:0',
            'late_fee_grace_days' => 'nullable|integer|min:0',
            'max_late_fee' => 'nullable|numeric|min:0',
            'proration_rule' => 'nullable|in:' . implode(',', FeeStructureItem::PRORATION_RULES),
            'min_payment_percentage' => 'nullable|numeric|min:0|max:100',
            'allow_partial_payment' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
        ];
    }

    protected function deleteItemRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_structure_items,id',
        ];
    }

    protected function getItemByIdRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_structure_items,id',
        ];
    }
}


<?php

namespace App\Http\Requests;

use App\Models\FeeDiscount;
use App\Models\Campus;
use App\Models\FeeType;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class FeeDiscountRequest extends BaseRequest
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
            $this->isMethod('POST') && $this->is('api/fee-discounts/create') => $this->createRules(),
            $this->isMethod('POST') && $this->is('api/fee-discounts') => $this->getBySchoolIdRules(),
            $this->isMethod('POST') && $this->is('api/fee-discounts/valid') => $this->getValidDiscountsRules(),
            $this->isMethod('POST') && $this->is('api/fee-discounts/calculate') => $this->calculateRules(),
            $this->isMethod('PUT'), $this->isMethod('PATCH') => $this->updateRules(),
            $this->isMethod('DELETE') => $this->deleteRules(),
            $this->isMethod('GET') && $this->is('api/fee-discounts/*') => $this->getByIdRules(),
            default => [],
        };
    }

    protected function createRules(): array
    {
        return [
            'school_id' => ['required', 'integer', 'exists:schools,id'],
            'campus_id' => ['nullable', 'integer', 'exists:campuses,id'],
            'name' => 'required|string|max:100',
            'code' => ['required', 'string', 'max:20', Rule::unique('fee_discounts', 'code')->where('school_id', $this->input('school_id'))],
            'discount_type' => 'required|in:' . implode(',', FeeDiscount::DISCOUNT_TYPES),
            'discount_value' => 'required|numeric|min:0',
            'category' => 'required|in:' . implode(',', FeeDiscount::CATEGORIES),
            'applicable_fee_type_ids' => 'nullable|array',
            'applicable_fee_type_ids.*' => 'integer|distinct|exists:fee_types,id',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'requires_approval' => 'nullable|boolean',
            'valid_from' => 'nullable|date',
            'valid_to' => 'nullable|date|after_or_equal:valid_from',
            'description' => 'nullable|string',
        ];
    }

    protected function updateRules(): array
    {
        return [
            'id' => ['required', 'integer', 'exists:fee_discounts,id'],
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'nullable|integer|exists:campuses,id',
            'name' => 'required|string|max:100',
            'code' => ['required', 'string', 'max:20', Rule::unique('fee_discounts', 'code')->where('school_id', $this->input('school_id'))->ignore($this->input('id'))],
            'discount_type' => 'required|in:' . implode(',', FeeDiscount::DISCOUNT_TYPES),
            'discount_value' => 'required|numeric|min:0',
            'category' => 'required|in:' . implode(',', FeeDiscount::CATEGORIES),
            'applicable_fee_type_ids' => 'nullable|array',
            'applicable_fee_type_ids.*' => 'integer|distinct|exists:fee_types,id',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'requires_approval' => 'nullable|boolean',
            'valid_from' => 'nullable|date',
            'valid_to' => 'nullable|date|after_or_equal:valid_from',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ];
    }

    protected function deleteRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_discounts,id',
        ];
    }

    protected function getBySchoolIdRules(): array
    {
        return [
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'nullable|integer|exists:campuses,id',
            'search' => 'nullable|string|max:255',
            'category' => 'nullable|in:' . implode(',', FeeDiscount::CATEGORIES),
            'discount_type' => 'nullable|in:' . implode(',', FeeDiscount::DISCOUNT_TYPES),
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
            'id' => 'required|integer|exists:fee_discounts,id',
        ];
    }

    protected function getValidDiscountsRules(): array
    {
        return [
            'school_id' => 'required|integer|exists:schools,id',
            'campus_id' => 'nullable|integer|exists:campuses,id',
            'fee_type_id' => 'nullable|integer|exists:fee_types,id',
        ];
    }

    protected function calculateRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_discounts,id',
            'fee_amount' => 'required|numeric|min:0',
            'fee_type_id' => 'required|integer|exists:fee_types,id',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $schoolId = $this->input('school_id');
            $campusId = $this->input('campus_id');

            if ($schoolId && $campusId && ! Campus::query()
                ->whereKey($campusId)->where('school_id', $schoolId)->exists()) {
                $validator->errors()->add('campus_id', 'The campus must belong to the selected school.');
            }

            $feeTypeIds = $this->input('applicable_fee_type_ids', []);
            if ($schoolId && is_array($feeTypeIds) && $feeTypeIds !== []) {
                $count = FeeType::query()->where('school_id', $schoolId)
                    ->whereIn('id', $feeTypeIds)->count();
                if ($count !== count(array_unique($feeTypeIds))) {
                    $validator->errors()->add('applicable_fee_type_ids', 'Every fee type must belong to the selected school.');
                }
            }

            if ($this->input('discount_type') === 'percentage' && (float) $this->input('discount_value', 0) > 100) {
                $validator->errors()->add('discount_value', 'A percentage discount cannot exceed 100.');
            }

            if ($this->input('discount_type') === 'full_waiver' && (float) $this->input('discount_value', 0) !== 0.0) {
                $validator->errors()->add('discount_value', 'A full waiver must have a discount value of 0.');
            }

            if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
                $ownsDiscount = FeeDiscount::query()->whereKey($this->input('id'))
                    ->where('school_id', $schoolId)->exists();
                if (! $ownsDiscount) {
                    $validator->errors()->add('id', 'The discount does not belong to the selected school.');
                }
            }
        });
    }
}


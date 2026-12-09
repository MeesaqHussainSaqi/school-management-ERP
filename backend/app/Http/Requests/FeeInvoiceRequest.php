<?php

namespace App\Http\Requests;

use App\Models\FeeInvoice;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class FeeInvoiceRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return match (true) {
            $this->isMethod('POST') && $this->is('api/fee-invoices/generate-single') => $this->generateSingleRules(),
            $this->isMethod('POST') && $this->is('api/fee-invoices/generate-bulk') => $this->generateBulkRules(),
            $this->isMethod('POST') && $this->is('api/fee-invoices') => $this->getByCampusIdRules(),
            $this->isMethod('GET') && $this->is('api/fee-invoices/*') => $this->getByIdRules(),
            default => [],
        };
    }

    protected function generateSingleRules(): array
    {
        return [
            'student_enrollment_id' => 'required|integer|exists:student_enrollments,id',
            'billing_month' => 'required|date_format:Y-m',
        ];
    }

    protected function generateBulkRules(): array
    {
        return [
            'campus_id' => 'required|integer|exists:campuses,id',
            //scope may be whole_campus or per-class, so we need to validate the scope accordingly
            'scope' => 'required|string|in:whole_campus,per_class',
            //if scope is per_class, class_id is required
            // 'class_id' => 'required_if:scope,per_class|integer|exists:classes,id',
            'class_id' => 'nullable|required_if:scope,per_class|integer|exists:school_classes,id',
            'billing_month' => 'required|date_format:Y-m',
            'invoice_date' => 'required|date_format:Y-m-d',
        ];
    }

    protected function getByCampusIdRules(): array
    {
        Log::info('getByCampusIdRules called with request data: ' . json_encode($this->all()));
        return [
            'campus_id' => 'required|integer|exists:campuses,id',
            'search' => 'nullable|string|max:255',
            'page_index' => 'nullable|integer|min:1',
            'page_size' => 'nullable|integer|min:1',
            'sort.order_by' => 'nullable|string',
            'sort.order_direction' => 'nullable|string|in:asc,desc',
            
            'filters' => 'sometimes|nullable|array',
            'filters.class_id' => 'sometimes|nullable|integer|exists:classes,id',
            'filters.billing_month' => 'sometimes|nullable|date_format:Y-m',
            'filters.status' => 'sometimes|nullable|in:draft,sent,partial,paid,overdue,cancelled,void',
            'relations' => 'sometimes|nullable|array',
            'relations.*' => [
                'string',
                Rule::in(FeeInvoice::allowedRelations()),
            ],
        ];
    }

    protected function getByIdRules(): array
    {
        return [
            'id' => 'required|integer|exists:fee_invoices,id',
        ];
    }
}
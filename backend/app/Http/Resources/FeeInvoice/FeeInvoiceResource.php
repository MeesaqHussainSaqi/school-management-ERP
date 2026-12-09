<?php

namespace App\Http\Resources\FeeInvoice;

use App\Http\Resources\Student\StudentEnrollmentResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\User\UserMiniResource;

class FeeInvoiceResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'school_id' => $this->school_id,
            'campus_id' => $this->campus_id,
            'student_enrollment_id' => $this->student_enrollment_id,
            'student_enrollment' => $this->whenLoaded('studentEnrollment', function () {
                return new StudentEnrollmentResource($this->studentEnrollment);
            }),
            'invoice_number' => $this->invoice_number,
            'invoice_date' => $this->invoice_date,
            'billing_month' => $this->billing_month,
            'due_date' => $this->due_date,
            'subtotal' => $this->subtotal,
            'total_item_discount' => $this->total_item_discount,
            'manual_discount_amount' => $this->manual_discount_amount,
            'manual_discount_reason' => $this->manual_discount_reason,
            'late_fee' => $this->late_fee,
            'adjustment_amount' => $this->adjustment_amount,
            'adjustment_reason' => $this->adjustment_reason,
            'total_amount' => $this->total_amount,
            'advance_applied' => $this->advance_applied,
            'paid_amount' => $this->paid_amount,
            'balance_amount' => $this->balance_amount,
            'status' => $this->status,
            'notes' => $this->notes,
            'sent_at' => $this->sent_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'items_count' => $this->whenCounted('items'),
            'items' => $this->whenLoaded('items', function () {
                return FeeInvoiceItemResource::collection($this->items);
            }),
            'generated_by' => $this->whenLoaded('generatedByUser', function () {
                return new UserMiniResource($this->generatedByUser);
            }),
            'created_by' => $this->whenLoaded('createdBy', function () {
                return new UserMiniResource($this->createdBy);
            }),
        ];
    }
}
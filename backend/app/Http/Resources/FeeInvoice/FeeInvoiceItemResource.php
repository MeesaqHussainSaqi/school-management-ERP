<?php

namespace App\Http\Resources\FeeInvoice;

use Illuminate\Http\Resources\Json\JsonResource;

class FeeInvoiceItemResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'fee_invoice_id' => $this->fee_invoice_id,
            'fee_structure_item_id' => $this->fee_structure_item_id,
            'fee_type_id' => $this->fee_type_id,
            'fee_concession_id' => $this->fee_concession_id,
            'installment_number' => $this->installment_number,
            'description' => $this->description,
            'original_amount' => $this->original_amount,
            'proration_factor' => $this->proration_factor,
            'prorated_amount' => $this->prorated_amount,
            'discount_amount' => $this->discount_amount,
            'late_fee_amount' => $this->late_fee_amount,
            'net_amount' => $this->net_amount,
            'paid_amount' => $this->paid_amount,
            'balance_amount' => $this->balance_amount,
            'status' => $this->status,
            'waiver_reason' => $this->waiver_reason,
            'waiver_date' => $this->waiver_date,
            'display_order' => $this->display_order,
        ];
    }
}
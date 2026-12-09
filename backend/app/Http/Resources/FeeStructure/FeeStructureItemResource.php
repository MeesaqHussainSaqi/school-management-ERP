<?php

namespace App\Http\Resources\FeeStructure;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\User\UserMiniResource;
use App\Http\Resources\FeeType\FeeTypeResource;

class FeeStructureItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            // 'id' => $this->id,
            'fee_structure_id' => $this->fee_structure_id,
            'fee_type_id' => $this->fee_type_id,
            'late_fee_rule_id' => $this->late_fee_rule_id,
            'amount' => $this->amount,
            'annual_amount' => $this->annual_amount,
            'billing_cycle' => $this->billing_cycle,
            'due_day' => $this->due_day,

            'late_fee_grace_days' => $this->late_fee_grace_days,
            'proration_rule' => $this->proration_rule,
            'min_payment_percentage' => $this->min_payment_percentage,
            'prorate' => $this->prorate,
            'display_order' => $this->display_order,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,

            // Related data
            'fee_type' => $this->whenLoaded('feeType', function () {
                return [
                    'id' => $this->feeType->id,
                    'name' => $this->feeType->name,
                    'code' => $this->feeType->code,
                    'category' => $this->feeType->category,
                    'frequency' => $this->feeType->frequency,
                ];
            }),
            'fee_structure' => $this->whenLoaded('feeStructure', function () {
                return [
                    'id' => $this->feeStructure->id,
                    'name' => $this->feeStructure->name,
                    'academic_year' => $this->feeStructure->academic_year,
                ];
            }),

            'created_by' => $this->whenLoaded('createdBy', function () {
                return new UserMiniResource($this->createdBy);
            }),
            'updated_by' => $this->whenLoaded('updatedBy', function () {
                return new UserMiniResource($this->updatedBy);
            }),
            'deleted_by' => $this->whenLoaded('deletedBy', function () {
                return new UserMiniResource($this->deletedBy);
            }),
        ];
    }
}


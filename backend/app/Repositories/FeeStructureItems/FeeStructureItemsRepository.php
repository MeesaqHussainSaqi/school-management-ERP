<?php

namespace App\Repositories\FeeStructureItems;

use App\Models\FeeStructure;
use App\Models\FeeStructureItem;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FeeStructureItemsRepository extends BaseRepository implements FeeStructureItemsRepositoryInterface
{
    public function __construct(FeeStructureItem $feeStructureItem, Request $request)
    {
        $this->model = $feeStructureItem;
        $this->modelName = class_basename($this->model);
    }

    public function create(array $data)
    {
        try{
            return FeeStructureItem::create($data);
        }catch(\Throwable $e){
             throw $e;
        }
    }

    public function GetById($id)
    {
        try {
            return $this->model->newQuery()
                ->with(['campus', 'class', 'section', 'items', 'items.feeType', ...$this->baseWith])
                ->withTrashed()
                ->find($id);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function update(array $data)
    {
        try{
            return parent::update($data);
        }catch(\Throwable $e){
             throw $e;
        }
    }

    public function delete($id)
    {
        try {
            return parent::delete($id);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function GetByStructureId($id)
    {
        try {
            return FeeStructureItem::with(['feeType'])->where('fee_structure_id', $id)->get();
        } catch (\Throwable $e) {
            throw $e;
        }
    }
    public function getDueStructureItems(int $feeStructureId, string $billingMonth): Collection
    {
        $billingMonthDate = Carbon::createFromFormat('Y-m', $billingMonth)->startOfMonth();

        return FeeStructureItem::query()
            ->where('fee_structure_id', $feeStructureId)
            ->where('status', 'active')
            ->get()
            ->filter(function (FeeStructureItem $item) use ($billingMonthDate) {
                if ($item->billing_cycle === 'Monthly') {
                    return true;
                }

                if (!$item->billing_period_start) {
                    return false;
                }

                return Carbon::parse($item->billing_period_start)->isSameMonth($billingMonthDate);
            })
            ->values();
    }
    public function cloneStructure(int $sourceId, array $targetData)
    {
        try {
            return DB::transaction(function () use ($sourceId, $targetData) {
                $source = $this->GetById($sourceId);
                
                if (!$source) {
                    return null;
                }

                // Create new structure with target data
                $newStructureData = [
                    'school_id' => $targetData['school_id'] ?? $source->school_id,
                    'campus_id' => $targetData['campus_id'] ?? $source->campus_id,
                    'class_id' => $targetData['class_id'] ?? $source->class_id,
                    'section_id' => $targetData['section_id'] ?? $source->section_id,
                    'academic_year' => $targetData['academic_year'],
                    'name' => $targetData['name'] ?? $source->name,
                    'description' => $targetData['description'] ?? $source->description,
                    'effective_from' => $targetData['effective_from'],
                    'effective_to' => $targetData['effective_to'],
                    'status' => 'draft',
                ];

                $newStructure = FeeStructure::create($newStructureData);

                // Clone items
                foreach ($source->items as $item) {
                    FeeStructureItem::create([
                        'fee_structure_id' => $newStructure->id,
                        'fee_type_id' => $item->fee_type_id,
                        'amount' => $item->amount,
                        'billing_cycle' => $item->billing_cycle,
                        'due_day' => $item->due_day,
                        'due_months' => $item->due_months,
                        'is_mandatory' => $item->is_mandatory,
                        'late_fee_type' => $item->late_fee_type,
                        'late_fee_value' => $item->late_fee_value,
                        'late_fee_grace_days' => $item->late_fee_grace_days,
                        'max_late_fee' => $item->max_late_fee,
                        'proration_rule' => $item->proration_rule,
                        'min_payment_percentage' => $item->min_payment_percentage,
                        'allow_partial_payment' => $item->allow_partial_payment,
                        'display_order' => $item->display_order,
                        'status' => $item->status,
                    ]);
                }

                return $newStructure->fresh(['items', 'items.feeType', ...$this->baseWith]);
            });
        } catch (\Throwable $e) {
            throw $e;
        }
    }
}


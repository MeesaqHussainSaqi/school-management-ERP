<?php

namespace App\Repositories\FeeStructure;

use App\Models\FeeStructure;
use App\Models\FeeStructureItem;
use App\Repositories\BaseRepository;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FeeStructureRepository extends BaseRepository implements FeeStructureRepositoryInterface
{
    public function __construct(FeeStructure $feeStructure)
    {
        $this->model = $feeStructure;
        $this->modelName = class_basename($this->model);
    }

    public function create(array $data)
    {
        try {
            return DB::transaction(function () use ($data) {
                $items = $data['items'] ?? [];
                unset($data['items']);
                Log::info("Creating Fee Structure with data", $data);
                $structure = FeeStructure::create($data);

                // Create items if provided
                foreach ($items as $itemData) {
                    $itemData['fee_structure_id'] = $structure->id;
                    FeeStructureItem::create($itemData);
                }

                // Reload with items
                return $structure->load(['items', 'items.feeType', ...$this->baseWith]);
            });
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function GetByCampusId(array $data)
    {
        try {
            $campusId = $data['campus_id'];
            $search = $data['search'] ?? null;
            $academicYear = $data['filters']['academic_year'] ?? null;
            $status = $data['filters']['status'] ?? null;
            $classId = $data['filters']['class_id'] ?? null;

            // $this->SetPaginationDetails($data);
            $this->query = $this->model->newQuery();

            // Eager load relationships
            $this->query->with(['class', 'items', 'items.feeType', ...$this->baseWith]);

            // Filter by campus_id
            $this->query->where('campus_id', $campusId);

            // Filter by class_id
            if (!empty($classId)) {
                $this->query->where('class_id', $classId);
            }

            // Filter by academic year
            if (!empty($academicYear)) {
                $this->query->where('academic_year', $academicYear);
            }
            // Filter by status
            if (!empty($status)) {
                Log::info("status");
                $this->query->where('status', $status);
            }

            // Apply search filter
            if (!empty($search)) {
                $this->query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('academic_year', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }
            return $this->query->orderBy($this->orderBy, $this->orderDirection)->get();
            // return $this->GetAll($data);
        } catch (\Throwable $e) {
            throw $e;
        }
    }
    public function getActiveFeeStructure(array $data): ?FeeStructure
    {
        $classId = $data['class_id'];
        $schoolId = $data['school_id'];
        $campusId = $data['campus_id'];
        $academicYear = $data['academic_year'] ?? null;

        $this->query = $this->model->newQuery();

        return FeeStructure::query()
            ->where('school_id', $schoolId)
            ->where('campus_id', $campusId)
            ->where('class_id', $classId)
            ->where('academic_year', $academicYear)
            ->where('status', 'active')
            ->whereDate('effective_from', '<=', now())
            ->whereDate('effective_to', '>=', now())
            ->first();
    }
    public function GetByClassId(array $data)
    {
        try {
            $classId = $data['class_id'];
            $sectionId = $data['section_id'] ?? null;
            $academicYear = $data['academic_year'] ?? null;
            $status = $data['status'] ?? null;

            $this->query = $this->model->newQuery();

            // Eager load relationships
            $this->query->with(['campus', 'class', 'section', 'items', 'items.feeType', ...$this->baseWith]);

            // Filter by class_id
            $this->query->where('class_id', $classId);

            // Filter by section_id
            if (!empty($sectionId)) {
                $this->query->where('section_id', $sectionId);
            }

            // Filter by academic year
            if (!empty($academicYear)) {
                $this->query->where('academic_year', $academicYear);
            }

            // Filter by status
            if (!empty($status)) {
                $this->query->where('status', $status);
            }

            return $this->query->orderBy($this->orderBy, $this->orderDirection)->get();
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function GetById($id)
    {
        try {
            return $this->model->newQuery()
                ->with(['class', 'items', 'items.feeType', ...$this->baseWith])
                ->withTrashed()
                ->find($id);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function update(array $data)
    {
        try {
            return DB::transaction(function () use ($data) {
                $items = $data['items'] ?? null;
                unset($data['items']);

                $structure = parent::update($data);

                if (!$structure) {
                    return null;
                }

                // Update items if provided
                if ($items !== null) {
                    foreach ($items as $itemData) {
                        if (isset($itemData['id'])) {
                            // Update existing item
                            $this->updateItem($itemData);
                        } else {
                            // Create new item
                            $itemData['fee_structure_id'] = $structure->id;
                            FeeStructureItem::create($itemData);
                        }
                    }
                }

                return $structure->fresh(['items', 'items.feeType', ...$this->baseWith]);
            });
        } catch (\Throwable $e) {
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

    public function addItem(array $data)
    {
        try {
            return FeeStructureItem::create($data);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function updateItem(array $data)
    {
        try {
            $id = $data['id'] ?? null;
            if (!$id) {
                return false;
            }

            $item = FeeStructureItem::find($id);
            if (!$item) {
                return false;
            }

            $item->update($data);
            return $item->fresh();
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function deleteItem($id)
    {
        try {
            $item = FeeStructureItem::find($id);
            if (!$item) {
                return false;
            }
            return $item->delete();
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function GetItemById($id)
    {
        try {
            return FeeStructureItem::with(['feeStructure', 'feeType'])
                ->withTrashed()
                ->find($id);
        } catch (\Throwable $e) {
            throw $e;
        }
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


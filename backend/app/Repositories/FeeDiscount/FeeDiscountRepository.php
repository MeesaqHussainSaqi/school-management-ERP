<?php

namespace App\Repositories\FeeDiscount;

use App\Models\FeeDiscount;
use App\Repositories\BaseRepository;
use Illuminate\Http\Request;

class FeeDiscountRepository extends BaseRepository implements FeeDiscountRepositoryInterface
{
    public function __construct(FeeDiscount $feeDiscount, Request $request)
    {
        $this->model = $feeDiscount;
        $this->modelName = class_basename($this->model);
    }

    public function create(array $data)
    {
        try {
            return FeeDiscount::create($data);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function GetBySchoolId(array $data)
    {
        try {
            $schoolId = $data['school_id'];
            $search = $data['search'] ?? null;
            $category = $data['category'] ?? null;
            $status = $data['status'] ?? null;
            $discountType = $data['discount_type'] ?? null;
            $campusId = $data['campus_id'] ?? null;

            $this->query = $this->model->newQuery()->with($this->baseWith);

            if ($campusId !== null) {
                $this->query->where('campus_id', $campusId);
            } else {
                $this->query->where('school_id', $schoolId);
            }

            // Filter by category
            if (!empty($category)) {
                $this->query->where('category', $category);
            }

            // Filter by discount_type
            if (!empty($discountType)) {
                $this->query->where('discount_type', $discountType);
            }

            // Filter by status
            if (!empty($status)) {
                $this->query->where('status', $status);
            }

            // Apply search filter
            if (!empty($search)) {
                $this->query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }

            return $this->query
                ->orderBy($this->orderBy, $this->orderDirection)
                ->get();
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function GetById($id)
    {
        try {
            return $this->model->newQuery()
                ->with($this->baseWith)
                ->find($id);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function update(array $data)
    {
        try {
            return parent::update($data);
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

    public function GetByCode(int $schoolId, string $code)
    {
        try {
            return $this->model->newQuery()
                ->where('school_id', $schoolId)
                ->where('code', $code)
                ->first();
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function GetValidDiscounts(int $schoolId, ?int $campusId = null, ?int $feeTypeId = null)
    {
        try {
            $now = now()->toDateString();

            $query = $this->model->newQuery()
                ->with($this->baseWith)
                ->where('school_id', $schoolId)
                ->where('status', 'active')
                ->where(function ($q) use ($now) {
                    $q->whereNull('valid_from')
                        ->orWhere('valid_from', '<=', $now);
                })
                ->where(function ($q) use ($now) {
                    $q->whereNull('valid_to')
                        ->orWhere('valid_to', '>=', $now);
                });

            if ($campusId !== null) {
                $query->where(function ($query) use ($campusId) {
                    $query->whereNull('campus_id')->orWhere('campus_id', $campusId);
                });
            }

            if ($feeTypeId !== null) {
                $query->where(function ($query) use ($feeTypeId) {
                    $query->whereNull('applicable_fee_type_ids')
                        ->orWhereJsonContains('applicable_fee_type_ids', $feeTypeId);
                });
            }

            return $query->orderBy('name')->get();
        } catch (\Throwable $e) {
            throw $e;
        }
    }
}

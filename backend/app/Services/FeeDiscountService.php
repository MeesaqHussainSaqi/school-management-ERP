<?php

namespace App\Services;

use App\Repositories\FeeDiscount\FeeDiscountRepositoryInterface;
use Illuminate\Support\Facades\Log;

class FeeDiscountService extends BaseService
{
    public function __construct(protected FeeDiscountRepositoryInterface $feeDiscountRepository) {}

    public function create(array $data)
    {
        try {
            $feeDiscount = $this->feeDiscountRepository->create($data);
            if (!$feeDiscount) {
                return null;
            }
            return $feeDiscount;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetBySchoolId(array $data)
    {
        try {
            return $this->feeDiscountRepository->GetBySchoolId($data);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetById($id)
    {
        try {
            $feeDiscount = $this->feeDiscountRepository->GetById($id);
            if (!$feeDiscount) {
                return null;
            }
            return $feeDiscount;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function update(array $data)
    {
        try {
            $feeDiscount = $this->feeDiscountRepository->update($data);
            if (!$feeDiscount) {
                return null;
            }
            return $feeDiscount;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function delete(array $data)
    {
        try {
            $id = $data['id'] ?? null;
            return $this->feeDiscountRepository->delete($id);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetByCode(int $schoolId, string $code)
    {
        try {
            return $this->feeDiscountRepository->GetByCode($schoolId, $code);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetValidDiscounts(int $schoolId, ?int $campusId = null, ?int $feeTypeId = null)
    {
        try {
            return $this->feeDiscountRepository->GetValidDiscounts($schoolId, $campusId, $feeTypeId);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function calculate(int $id, int $feeTypeId, float $feeAmount): ?array
    {
        $discount = $this->feeDiscountRepository->GetById($id);

        if (! $discount || ! $discount->isValid() || ! $discount->appliesToFeeType($feeTypeId)) {
            return null;
        }

        $discountAmount = $discount->calculateDiscountAmount($feeAmount);

        return [
            'discount_id' => $discount->id,
            'fee_type_id' => $feeTypeId,
            'fee_amount' => round($feeAmount, 2),
            'discount_amount' => $discountAmount,
            'net_amount' => round(max(0, $feeAmount - $discountAmount), 2),
        ];
    }
}

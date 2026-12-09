<?php

namespace App\Services;

use App\Repositories\FeeType\FeeTypeRepositoryInterface;
use Illuminate\Support\Facades\Log;

class FeeTypeService extends BaseService
{
    public function __construct(protected FeeTypeRepositoryInterface $feeTypeRepository) {}

    public function create(array $data)
    {
        try {
            $feeType = $this->feeTypeRepository->create($data);
            if (!$feeType) {
                return null;
            }
            return $feeType;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetByCampusId($req)
    {
        try {
            return $this->feeTypeRepository->GetByCampusId($req->all());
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
            $feeType = $this->feeTypeRepository->GetById($id);
            if (!$feeType) {
                return null;
            }
            return $feeType;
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
            $feeType = $this->feeTypeRepository->update($data);
            if (!$feeType) {
                return null;
            }
            return $feeType;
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
            return $this->feeTypeRepository->delete($id);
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
            return $this->feeTypeRepository->GetByCode($schoolId, $code);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}


<?php

namespace App\Services;

use App\Repositories\FeeStructureItems\FeeStructureItemsRepositoryInterface;
use Illuminate\Support\Facades\Log;

class FeeStructureItemsService extends BaseService
{
    public function __construct(protected FeeStructureItemsRepositoryInterface $feeStructureItemsRepository) {}

    public function create(array $data)
    {
        try {
            $feeStructure = $this->feeStructureItemsRepository->create($data);
            if (!$feeStructure) {
                return null;
            }
            return $feeStructure;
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
            $feeStructure = $this->feeStructureItemsRepository->GetById($id);
            if (!$feeStructure) {
                return null;
            }
            return $feeStructure;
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
            $feeStructure = $this->feeStructureItemsRepository->update($data);
            if (!$feeStructure) {
                return null;
            }
            return $feeStructure;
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
            return $this->feeStructureItemsRepository->delete($id);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
    public function GetByStructureId($id)
    {
        try {
            $item = $this->feeStructureItemsRepository->GetByStructureId($id);
            if (!$item) {
                return null;
            }
            return $item;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}


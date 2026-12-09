<?php

namespace App\Services;

use App\Repositories\FeeStructure\FeeStructureRepositoryInterface;
use Illuminate\Support\Facades\Log;

class FeeStructureService extends BaseService
{
    public function __construct(protected FeeStructureRepositoryInterface $feeStructureRepository) {}

    public function create(array $data)
    {
        try {
                Log::info("Creating Fee Structure with data in Service", $data);

            $feeStructure = $this->feeStructureRepository->create($data);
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

    // public function GetBySchoolId($req)
    // {
    //     try {
    //         return $this->feeStructureRepository->GetBySchoolId($req->all());
    //     } catch (\Throwable $e) {
    //         Log::error("Error in " . __METHOD__, [
    //             'error' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString()
    //         ]);
    //         throw $e;
    //     }
    // }

    public function GetByCampusId($data)
    {
        try {
            return $this->feeStructureRepository->GetByCampusId($data);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetByClassId($req)
    {
        try {
            return $this->feeStructureRepository->GetByClassId($req->all());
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
            $feeStructure = $this->feeStructureRepository->GetById($id);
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
            $feeStructure = $this->feeStructureRepository->update($data);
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
            return $this->feeStructureRepository->delete($id);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function addItem(array $data)
    {
        try {
            $item = $this->feeStructureRepository->addItem($data);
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

    public function updateItem(array $data)
    {
        try {
            $item = $this->feeStructureRepository->updateItem($data);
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

    public function deleteItem(array $data)
    {
        try {
            $id = $data['id'] ?? null;
            return $this->feeStructureRepository->deleteItem($id);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetItemById($id)
    {
        try {
            $item = $this->feeStructureRepository->GetItemById($id);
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

    public function cloneStructure(int $sourceId, array $targetData)
    {
        try {
            $feeStructure = $this->feeStructureRepository->cloneStructure($sourceId, $targetData);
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
}


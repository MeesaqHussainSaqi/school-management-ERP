<?php

namespace App\Services;

use App\Repositories\Class\ClassTemplateRepositoryInterface;
use Illuminate\Support\Facades\Log;

class ClassTemplateService extends BaseService
{
    public function __construct(protected ClassTemplateRepositoryInterface $classTemplateRepository) {}

    public function GetAll(array $data)
    {
        try {
            $classTemplates = $this->classTemplateRepository->GetAll($data);
            if (!$classTemplates) {
                return null;
            }
            return $classTemplates;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}


<?php

namespace App\Repositories\OtherLOV;

class OtherLOVRepository implements OtherLOVRepositoryInterface
{
    public function GetByModel($modelName, array $filters = []){
        try{
            $query = $modelName::query()
                ->where('status', 'active');
            
            $allowed = property_exists($modelName, 'filterable') ? $modelName::$filterable : [];

            foreach ($filters as $key => $value) {
                if ($value === null || $value === '') 
                    continue;
                if (!empty($allowed) && !in_array($key, $allowed, true)) 
                    continue;
                $query->where($key, $value);
            }
            return $query->get();
        }catch(\Throwable $e){
             throw $e; 
        }
    }
}

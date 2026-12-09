<?php
namespace App\Repositories\LOV;

use App\Configurations\Constant;
use App\Repositories\BaseRepository;
use App\Repositories\LOV\LOVRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LOVRepository implements LOVRepositoryInterface
{
    public function create($data, $modelName)
    {
        Log::info('Creating record in model: ');
        // Log::info('Request Data: ' . print_r($data->all()));
        return $modelName::create($data);
    }
    public function update($data, $modelName)
    {
        try{
            $id = $data['id'] ?? null;
            if (!$id) {
                return false;
            }
            $result = $modelName::find($id);
            if (!$result) {
                return false;
            }
            if (!$result->update($data)) {
                return false;
            }
            return $result;
        }catch(\Throwable $e){
             throw $e;
        }
    }

    public function GetAll()
    {
        try {
            $modelDirectory = app_path('Models/LOV');
            $models = scandir($modelDirectory);

            $data = collect();

            foreach ($models as $model) {
                if ($model != '.' && $model != '..') {
                    $modelName = pathinfo($model, PATHINFO_FILENAME);
                    $modelClass = "App\\Models\\LOV\\{$modelName}";

                    if (class_exists($modelClass)) {
                        $records = $modelClass::where('status', 'active')
                            ->select('id', 'name')
                            ->get();

                        $data->put($modelName, $records);
                    }
                }
            }

            return $data;

        } catch (\Throwable $e) {
            Log::error("Error fetching LOV models: " . $e->getMessage());
            throw $e;
        }
    }

    public function GetByModel($modelName, array $filters = []){
        try{
            $query = $modelName::query()
                ->with(['createdBy','updatedBy','deletedBy'])
                ->where('status', 'active');

            $allowed = property_exists($modelName, 'filterable') ? $modelName::$filterable : [];

            $isDesignation = $modelName === \App\Models\LOV\Designation::class;
            $schoolId  = $filters['school_id'] ?? null;

            if ($isDesignation && $schoolId !== null && $schoolId !== '') {
                $query->where(function ($q) use ($schoolId) {
                    $q->whereNull('school_id')
                    ->orWhere('school_id', $schoolId);
                });
                unset($filters['school_id']); // prevent double-applying below
            }
            // ──────────────────────────────────────────────────────────────────
        
            foreach ($filters as $key => $value) {
                if ($value === null || $value === '') 
                    continue;
                if (!empty($allowed) && !in_array($key, $allowed, true)) 
                    continue;
                $query->where($key, $value);
            }
            Log::info("LOV Query: " . $query->toSql(), $query->getBindings());
            return $query->get();
        }catch(\Throwable $e){
             throw $e; 
        }
    }
    

    public function delete($id, $modelName)
    {
        try{
            $record = $modelName::find($id);
            if(!$record){
                return false;
            }
            return (bool) $record->delete();
        }catch(\Throwable $e){
             throw $e;
        }
    }
}


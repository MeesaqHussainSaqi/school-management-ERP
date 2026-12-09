<?php
namespace App\Services;

use App\Configurations\Constant;
use App\Http\Resources\Class\ClassResource;
use App\Http\Resources\LOV\LOVResource;
use App\Models\SchoolClass;
use App\Repositories\LOV\LOVRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function PHPUnit\Framework\isNumeric;

class LOVService extends BaseService
{
    public $modelNamesArray;
    private $modelName;
    // private $id;
    protected $lovRepository;
    protected $lovFilters;

    public function __construct(LOVRepositoryInterface $lovRepository, Request $request)
    {
        // Get list of models from directory
        $modelDirectory = app_path('Models/LOV');
        $models = scandir($modelDirectory);

        foreach ($models as $model) {
            // Exclude . and .. directories
            if ($model != '.' && $model != '..') {
                // Remove file extension and add to array
                $this->modelNamesArray[] = pathinfo($model, PATHINFO_FILENAME);
            }
        }
        $this->lovRepository = $lovRepository;
        // Prefer route param for model (api: /lovs/{model})
        $routeModel = $request->route('model');
        $this->lovFilters = $request->query();
        Log::info("routeModel",[$this->lovFilters]);
        $incomingModel = $routeModel ?: ($request->model ?? null);
        if($incomingModel){
            if (in_array($incomingModel, $this->modelNamesArray)) {
                $this->modelName = "App\\Models\\LOV\\" . $incomingModel;
            }
        }
        // $this->id = $request->id;
    }
    public function create(array $data)
    {
        try {
            if(!$this->modelName){
                return null;
            }
            return $this->lovRepository->create($data, $this->modelName);
        } catch(\Throwable $e) {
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
            $result = $this->lovRepository->update($data, $this->modelName);
            if(!$result){
                return null;
            }
            return $result;
        } catch(\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
    public function GetByModel()
    {
        try {
            // $filters = request()->query('filters', []);
            return $this->lovRepository->GetByModel($this->modelName, $this->lovFilters);
        } catch(\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
        
    }
    public function GetAll()
    {
        try {
            return $this->lovRepository->GetAll();
        } catch(\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
        
    }

    public function delete($id)
    {
        try {
            return $this->lovRepository->delete($id, $this->modelName);
        } catch(\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

}

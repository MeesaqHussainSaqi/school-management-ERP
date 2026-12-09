<?php
namespace App\Services;

use App\Configurations\Constant;
use App\Http\Resources\Class\ClassResource;
use App\Http\Resources\LOV\LOVResource;
use App\Http\Resources\OtherLOV\OtherLOVResource;
use App\Models\SchoolClass;
use App\Repositories\OtherLOV\OtherLOVRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function PHPUnit\Framework\isNumeric;

class OtherLOVService extends BaseService
{
    public $modelNamesArray;
    private $modelName;
    // private $id;
    protected $otherLovRepository;
    protected $lovFilters;

    public function __construct(OtherLOVRepositoryInterface $otherLovRepository, Request $request)
    {
        // Get list of models from directory
        $modelDirectory = app_path('Models');
        $models = scandir($modelDirectory);

        foreach ($models as $model) {
            // Exclude . and .. directories
            if ($model != '.' && $model != '..') {
                // Remove file extension and add to array
                $this->modelNamesArray[] = pathinfo($model, PATHINFO_FILENAME);
            }
        }
        $this->otherLovRepository = $otherLovRepository;
        // Prefer route param for model (api: /lovs/{model})
        $routeModel = $request->route('model');
        // $this->lovFilters = $request->query();
        $this->lovFilters = $request->except('label');
        Log::info("other lovFilters",[$this->lovFilters]);
        $incomingModel = $routeModel ?: ($request->model ?? null);
        if($incomingModel){
            if (in_array($incomingModel, $this->modelNamesArray)) {
                $this->modelName = "App\\Models\\" . $incomingModel;
            }
        }
        // $this->id = $request->id;
    }
    public function GetByModel()
    {
        try {
            Log::info("LOV Result for model {$this->modelName}");

            if(!$this->modelName){
                return null;
            }
            
            $result = $this->otherLovRepository->GetByModel($this->modelName,$this->lovFilters);
            // Normalize to a generic LOV shape { id, name }
            $collection = OtherLOVResource::collection($result);
            return method_exists($collection, 'resolve') ? $collection->resolve() : $collection;
        } catch(\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

}

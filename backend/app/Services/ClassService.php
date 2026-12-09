<?php
namespace App\Services;

use App\Http\Resources\Class\ClassResource;
use App\Models\SchoolClass;
use App\Repositories\Class\ClassRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function PHPUnit\Framework\isNumeric;

class ClassService extends BaseService
{
    public function __construct(protected ClassRepositoryInterface $classRepository){}

    public function create(array $data)
    {
        try {
            $class = $this->classRepository->create($data);
            if(!$class){
                return null;
            }
            return $class;
        } catch(\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetByCampusId($req)
    {   
        try{
            $classes = $this->classRepository->GetByCampusId($req->all());
            Log::info("classes ",["classes"=>$classes]);
            return $classes;
        }catch(\Throwable $e){
            Log::error("Error in " . __METHOD__, [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetById($id)
    {
        try{
            $class = $this->classRepository->GetById($id);
            if(!$class){
                return null;
            }
            return $class;
        }catch(\Throwable $e){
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
            $class = $this->classRepository->update($data);
            if(!$class){
                return null;
            }
            return $class;
        } catch(\Throwable $e) {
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
            return $this->classRepository->delete($id);
        } catch(\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}

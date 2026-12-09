<?php
namespace App\Services;

use App\Http\Resources\School\SchoolResource;
use App\Models\School;
use App\Repositories\School\SchoolRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class SchoolService extends BaseService
{
    public function __construct(protected SchoolRepositoryInterface $schoolRepository){}

    public function create(array $data)
    {
        try {
            $school = $this->schoolRepository->create($data);
            if(!$school){
                return null;
            }
            return $school;
        } catch(\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetAll($data)
    {   
        try{
            return $this->schoolRepository->GetAll($data);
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
            $school = $this->schoolRepository->GetById($id);
            if(!$school){
                return null;
            }
            return $school;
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
            $school = $this->schoolRepository->update($data);
            if(!$school){
                return null;
            }
            return $school;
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
            $id = $data['id'];          
            return $this->schoolRepository->delete($id);
        } catch(\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}


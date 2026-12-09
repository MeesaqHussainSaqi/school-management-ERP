<?php
namespace App\Services;

use App\Http\Resources\Section\SectionResource;
use App\Models\Section;
use App\Repositories\Section\SectionRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function PHPUnit\Framework\isNumeric;

class SectionService extends BaseService
{
    public function __construct(protected SectionRepositoryInterface $sectionRepository){}

    public function create(array $data)
    {
        try {
            $section = $this->sectionRepository->create($data);
            if(!$section){
                return null;
            }
            return $section;
        } catch(\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetAll($req)
    {   
        try{
            return $this->sectionRepository->GetAll($req->all());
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
            $section = $this->sectionRepository->GetById($id);
            if(!$section){
                return null;
            }
            return $section;
        }catch(\Throwable $e){
            Log::error("Error in " . __METHOD__, [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function getByClassId($request)
    {
        try{
            $validated = $request->validated();
            $classId = $validated['class_id'];
            
            return $this->sectionRepository->getByClassId($classId, $validated);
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
            $section = $this->sectionRepository->update($data);
            if(!$section){
                return null;
            }
            return $section;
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
            
            return $this->sectionRepository->delete($id);
        } catch(\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}

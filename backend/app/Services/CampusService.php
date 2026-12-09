<?php
namespace App\Services;

use App\Http\Resources\Campus\CampusResource;
use App\Models\SchoolCampus;
use App\Repositories\Campus\CampusRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CampusService extends BaseService
{
    public function __construct(protected CampusRepositoryInterface $campusRepository){}
    public function create(array $data)
    {
        try {
            $campus = $this->campusRepository->create($data);
            if(!$campus){
                return null;
            }
            return $campus;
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
            return $this->campusRepository->GetAll($req->all());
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
            $campus = $this->campusRepository->GetById($id);
            if(!$campus){
                return null;
            }
            return $campus;
        }catch(\Throwable $e){
            Log::error("Error in " . __METHOD__, [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function GetBySchoolId(Request $req)
    {
        try{
            $schoolId = $req['school_id'] ?? null;
            // if (!$schoolId) {
            //     return $this->SetMissingParameterResponse('school_id');
            // }
            // if (!is_numeric($schoolId)) {
            //     return $this->SetInvalidParameterResponse('school_id', $schoolId);
            // }

            $campuses = $this->campusRepository->GetBySchoolId($schoolId);
            if(!$campuses){
                return null;
            }
            return $campuses;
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
            $campus = $this->campusRepository->update($data);
            if(!$campus){
                return null;
            }
            return $campus;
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
            return $this->campusRepository->delete($id);
        } catch(\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}

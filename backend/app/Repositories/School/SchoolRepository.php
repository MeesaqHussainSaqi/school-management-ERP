<?php
namespace App\Repositories\School;

use App\Models\School;
use App\Repositories\BaseRepository;
use App\Repositories\School\SchoolRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SchoolRepository extends BaseRepository implements SchoolRepositoryInterface
{
    public function __construct(School $school, Request $request)
    {
        $this->model = $school;
        $this->modelName = class_basename($this->model);
        $this->baseWith = array_merge($this->baseWith, ['country']);
    }

    public function create(array $data)
    {
        try{
            return School::create($data);
        }catch(\Throwable $e){
             throw $e;
        }
    }

    public function GetAll($req)
    {
        try {
            $search = $req['search'] ?? null;
            $filters = $req['filters'] ?? [];
            $campusStatus = $req['campus_status'] ?? null;
            Log::info('campusStatus'. $campusStatus);
            parent::SetPaginationDetails($req);
            $this->query = $this->model->newQuery();

            // --- FILTER SCHOOLS BASED ON CAMPUSES ---
            if ($campusStatus) {
                // only schools that have campuses with the given status
                // $this->query->whereHas('campuses', fn($q) => $q->where('status', $campusStatus));

                // and load only those campuses
                $campusesWith = ['campuses' => fn($q) => $q->where('status', $campusStatus)];
            } else {
                // only schools that have any campus
                // $this->query->whereHas('campuses');

                // load all campuses
                $campusesWith = ['campuses'];
            }

            // --- ENSURE WE ALSO LOAD COUNTRY ---
            $this->baseWith = array_merge(
                $this->baseWith,
                $campusesWith,
            );

            // --- SEARCH ---
            if (!empty($search)) {
                $this->query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('school_code', 'like', "%{$search}%")
                    ->orWhere('registration_number', 'like', "%{$search}%")
                    ->orWhere('central_email', 'like', "%{$search}%");
                });
            }

            // --- FILTERS ---
            $this->applyFilters($filters);

            return parent::GetAll($req);
        } catch (\Throwable $e) {
            throw $e; 
        }
    }



    /**
     * Apply custom filters to the query
     * 
     * @param array $filters
     * @return void
     */
    protected function applyFilters(array $filters)
    {
        // Filter by status
        if (!empty($filters['status'])) {
            $this->query->where('status', $filters['status']);
        }

        // Filter by country_id
        if (!empty($filters['country_id'])) {
            $this->query->where('country_id', $filters['country_id']);
        }

        // Filter by school_type
        if (!empty($filters['school_type'])) {
            $this->query->where('school_type', $filters['school_type']);
        }
    }

    public function GetById($id){
        try{
            return parent::GetById($id);
        }catch(\Throwable $e){
             throw $e; 
        }
    }
    public function update(array $data)
    {
        try{
            return parent::update($data);
        }catch(\Throwable $e){
             throw $e;
        }
    }

    public function delete($id)
    {
        try{
            return parent::delete($id);
        }catch(\Throwable $e){
             throw $e;
        }
    }
}


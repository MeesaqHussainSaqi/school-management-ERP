<?php

namespace App\Repositories\FeeType;

use App\Models\FeeType;
use App\Repositories\BaseRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FeeTypeRepository extends BaseRepository implements FeeTypeRepositoryInterface
{
    public function __construct(FeeType $feeType, Request $request)
    {
        $this->model = $feeType;
        $this->modelName = class_basename($this->model);
    }

    public function create(array $data)
    {
        try {
            return FeeType::create($data);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function GetByCampusId(array $data)
    {
        try {
            $campusId = $data['campus_id'];
            $search = $data['search'] ?? null;
            $status = $data['status'] ?? null;

            $this->SetPaginationDetails($data);
            $this->query = $this->model->newQuery();

            // Eager load audit fields
            $this->query->with('category', ...$this->baseWith);

            // Filter by campus_id
            $this->query->where('campus_id', $campusId);

            // Filter by status
            if (!empty($status)) {
                $this->query->where('status', $status);
            }

            // Apply search filter
            if (!empty($search)) {
                $this->query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // Return paginated results
            return $this->GetAll($data);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function GetById($id)
    {
        try {
            return $this->model->newQuery()
                ->with([...$this->baseWith])
                ->withTrashed()
                ->find($id);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function update(array $data)
    {
        try {
            return parent::update($data);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function delete($id)
    {
        try {
            return parent::delete($id);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    public function GetByCode(int $schoolId, string $code)
    {
        try {
            return $this->model->newQuery()
                ->where('school_id', $schoolId)
                ->where('code', $code)
                ->first();
        } catch (\Throwable $e) {
            throw $e;
        }
    }
}


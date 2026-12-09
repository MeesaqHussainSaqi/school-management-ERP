<?php

namespace App\Services;

use App\Models\Subject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SubjectService extends BaseService
{
    /**
     * Create a new subject
     */
    public function create(array $data)
    {
        try {
            $data['created_by'] = auth()->id();
            
            return Subject::create($data);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Get all subjects with pagination
     */
    public function GetAll(array $data)
    {
        try {
            $page_size = $data['page_size'] ?? 10;
            $page_index = $data['page_index'] ?? 1;
            $search = $data['search'] ?? '';
            $order_by = $data['sort']['order_by'] ?? 'id';
            $order_direction = $data['sort']['order_direction'] ?? 'desc';

            $query = Subject::with(['campus']);

            // Apply campus filter
            if (isset($data['campus_id'])) {
                $query->where('campus_id', $data['campus_id']);
            }

            // Apply search
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%");
                });
            }

            // Apply filters
            if (isset($data['is_active'])) {
                $query->where('is_active', $data['is_active']);
            }

            if (isset($data['type'])) {
                $query->where('type', $data['type']);
            }

            // Sorting
            $query->orderBy($order_by, $order_direction);

            // Paginate
            return $query->paginate($page_size, ['*'], 'page', $page_index);
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Get subjects by campus
     */
    public function GetByCampus(array $data)
    {
        try {
            $query = Subject::where('campus_id', $data['campus_id']);

            if (isset($data['is_active'])) {
                $query->where('is_active', $data['is_active']);
            }

            if (isset($data['type'])) {
                $query->where('type', $data['type']);
            }

            return $query->orderBy('name', 'asc')->get();
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Get subject by ID
     */
    public function GetById($id)
    {
        try {
            $subject = Subject::with(['campus'])->find($id);

            if (!$subject) {
                return null;
            }

            return $subject;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Update subject
     */
    public function update(array $data)
    {
        try {
            $subject = Subject::find($data['id']);

            if (!$subject) {
                return null;
            }

            $data['updated_by'] = auth()->id();
            $subject->update($data);

            return $subject;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Delete subject
     */
    public function delete($id)
    {
        try {
            $subject = Subject::find($id);

            if (!$subject) {
                return null;
            }

            $subject->update(['deleted_by' => auth()->id()]);
            $subject->delete();

            return true;
        } catch (\Throwable $e) {
            Log::error("Error in " . __METHOD__, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}

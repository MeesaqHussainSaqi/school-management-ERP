<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
class LovRequest extends BaseRequest
{
    private $model;
    private $table;
    private $validModels;
    private $modelClass;
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        $this->model = $this->route('model');

        // Get list of valid model names from directory
        $this->validModels = $this->getValidModelNames();
        Log::info("Valid models", ['models' => $this->validModels]);
        // Default table (if invalid model)
        $this->table = null;

        // Only build the model if it's valid
        if (in_array($this->model, $this->validModels)) {
            $this->modelClass = "App\\Models\\LOV\\$this->model";
            $this->table = (new $this->modelClass)->getTable();
        }   
        return match (true) {
            $this->isMethod('POST') => $this->createRules(),
            $this->isMethod('PUT'), $this->isMethod('PATCH') => $this->updateRules(),
            $this->isMethod('DELETE') => $this->deleteRules(),
            $this->isMethod('GET') => $this->getRules(),
            default => [],
        };
    }
    protected function createRules(): array
    {
        $rules = [
            'model' => [Rule::in($this->validModels)],

            'name' => array_filter([
                'required',
                'string',
                'max:255',
                // Only apply unique rule if table exists
                $this->table ? Rule::unique($this->table, 'name') : null,
            ]),
        ];

        if ($this->model === 'Province' || $this->model === 'City') {
            $rules['country_id'] = 'required|integer|exists:lov_countries,id';
        }

        if ($this->model === 'City') {
            $rules['province_id'] = 'required|integer|exists:lov_provinces,id';
        }

        return $rules;
    }

    protected function updateRules(): array
    {
        return [
            'model' => ['required', Rule::in($this->validModels)],
            'id' => 'required|integer|exists:' . $this->table . ',id',
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique($this->table, 'name')->ignore($this->id),
            ],
        ];
    }

    protected function getRules(): array
    {
        return [
            'model' => [Rule::in($this->validModels)],
        ];
    }
    protected function deleteRules(): array
    {
        return [
            'model' => [Rule::in($this->validModels)],
            'id' => 'required|integer|exists:users,id',
        ];
    }
    protected function getValidModelNames(): array
    {
        $modelDirectory = app_path('Models/LOV');

        // Get all files and remove . and ..
        $files = array_diff(scandir($modelDirectory), ['.', '..']);

        // Remove file extensions (.php)
        return array_map(function ($file) {
            return pathinfo($file, PATHINFO_FILENAME);
        }, $files);
    }

    // public function messages(): array
    // {
    //     return [
    //         // General model validation
    //         'model.in' => 'Requested LOV is invalid.',
    //     ];
    // }
}

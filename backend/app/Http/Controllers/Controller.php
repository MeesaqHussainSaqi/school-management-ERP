<?php

namespace App\Http\Controllers;

use App\Configurations\Constant;
use Illuminate\Support\Facades\Log;

abstract class Controller
{
     protected string $orderBy = 'id';
    protected string $orderDirection = 'desc';

    /**
     * Get model name from service class name
     * UserService -> User, ClassService -> Class, SectionService -> Section
     */
    protected function getModelName(): string
    {
        $className = class_basename(static::class);
        Log::info(['Class Name:' => $className]); // Log the class name for debugging
        $modelName = str_replace('Controller', '', $className);
        Log::info(['Model Name:' => $modelName]); // Log the model name for debugging
        // Handle special cases
        if ($modelName === 'Class') {
            $modelName = 'Class'; // Keep as is for ClassService
        }
        
        return $modelName;
    }

    /**
     * Get plural model name for grid responses
     * User -> Users, Class -> Classes, Section -> Sections
     */
    protected function getPluralModelName(): string
    {
        $modelName = $this->getModelName();
        
        // Handle special pluralization cases
        if ($modelName === 'Class') {
            return 'Classes';
        }
        
        // Default: add 's' to the end
        return $modelName . 's';
    }
    public function SetSuccessResponse($message = null, $code = Constant::SUCCESS_CODE)
    {
        return [
            'code' => $code,
            'message' => $message ?? Constant::MESSAGE_SUCCESS,
            'status' => Constant::STATUS_SUCCESS
        ];
    }
    public function SetFailedResponse($message = Constant::MESSAGE_FAILED, $code = Constant::BAD_REQUEST_CODE)
    {
        return [
            'code' => $code,
            'message' => $message,
            'status' => Constant::STATUS_FAILED
        ];
    }

    public function SetCreateResponse($data, $modelName = null)
    {
        $modelName = $modelName ?? $this->getModelName();
        return [
            'results' => (object)['values' => $data],
            'code' => Constant::CREATED_CODE,
            'message' => $this->formatMessage(Constant::MESSAGE_CREATE_SUCCESS, $modelName),
            'status' => Constant::STATUS_SUCCESS
        ];
    }
    // public function SetGridResponse($data,$metaData, $modelName = null)
    // {
    //     $modelName = $modelName ?? $this->getPluralModelName();
    //     return [
    //         'results' => [
    //             'values' => $data->items()
    //         ],
    //         'pagination' => [
    //             'total' => $data->total(),
    //             'page_size' => $data->perPage(),
    //             'current_page' => $data->currentPage(),
    //             'last_page' => $data->lastPage(),
    //             'order_by' => $metaData['order_by'],
    //             'order_direction' => $metaData['order_direction'],
    //         ],
    //         'code' => Constant::SUCCESS_CODE,
    //         'message' => $this->formatMessage(Constant::MESSAGE_FETCH_SUCCESS, $modelName),
    //         'status' => Constant::STATUS_SUCCESS
    //     ];
    // }
    public function SetGridResponse($data, $metaData = [], $modelName = null)
    {
        $modelName = $modelName ?? $this->getPluralModelName();

        // Determine if $data is a ResourceCollection
        $isResourceCollection = method_exists($data, 'resolve');

        // Get transformed values (if resource), else raw items
        $values = $isResourceCollection ? $data->resolve() : $data->items();

        // Get paginator (inside resource or direct)
        $paginator = $isResourceCollection && property_exists($data, 'resource')
            ? $data->resource
            : $data;

        return [
            'results' => [
                'values' => $values,
            ],
            'pagination' => [
                'total' => method_exists($paginator, 'total') ? $paginator->total() : null,
                'page_size' => method_exists($paginator, 'perPage') ? $paginator->perPage() : null,
                'page_index' => method_exists($paginator, 'currentPage') ? $paginator->currentPage() : null,
                // 'last_page' => method_exists($paginator, 'lastPage') ? $paginator->lastPage() : null,
                'order_by' => $metaData['order_by'] ?? null,
                'order_direction' => $metaData['order_direction'] ?? null,
            ],
            'code' => Constant::SUCCESS_CODE,
            'message' => $this->formatMessage(Constant::MESSAGE_FETCH_SUCCESS, $modelName),
            'status' => Constant::STATUS_SUCCESS,
        ];
    }
    public function SetListResponse($data, $modelName = null)
    {
        $modelName = $modelName ?? $this->getPluralModelName();
        
        return [
            'results' => [
                'values' => $data
            ],
            'code' => Constant::SUCCESS_CODE,
            'message' => $this->formatMessage(Constant::MESSAGE_FETCH_SUCCESS, $modelName),
            'status' => Constant::STATUS_SUCCESS
        ];
    }

    public function SetSingleResponse($data, $modelName = null)
    {
        $modelName = $modelName ?? $this->getModelName();
        return [
            'results' => (object)['values' => $data],
            'code' => Constant::SUCCESS_CODE,
            'message' => $this->formatMessage(Constant::MESSAGE_FETCH_SUCCESS, $modelName),
            'status' => Constant::STATUS_SUCCESS
        ];
    }
    public function SetUpdateResponse($data, $modelName = null)
    {
        $modelName = $modelName ?? $this->getModelName();
        return [
            'results' => (object)['values' => $data],
            'code' => Constant::SUCCESS_CODE,
            'message' => $this->formatMessage(Constant::MESSAGE_UPDATE_SUCCESS, $modelName),
            'status' => Constant::STATUS_SUCCESS
        ];
    }
    public function SetDeleteResponse($modelName = null)
    {
        $modelName = $modelName ?? $this->getModelName();
        return [
            'code' => Constant::SUCCESS_CODE,
            'message' => $this->formatMessage(Constant::MESSAGE_DELETE_SUCCESS, $modelName),
            'status' => Constant::STATUS_SUCCESS
        ];
    }
    

    public function SetFailedDeleteResponse($modelName = null)
    {
        $modelName = $modelName ?? $this->getModelName();
        return [
            'code' => Constant::SERVER_ERROR_CODE,
            'message' => $this->formatMessage(Constant::MESSAGE_DELETE_FAILED, $modelName),
            'status' => Constant::STATUS_ERROR
        ];
    }

    public function SetFailedCreateResponse($modelName = null)
    {
        $modelName = $modelName ?? $this->getModelName();
        return [
            'results' => (object)['values' => null],
            'code' => Constant::SERVER_ERROR_CODE,
            'message' => $this->formatMessage(Constant::MESSAGE_CREATE_FAILED, $modelName),
            'status' => Constant::STATUS_ERROR
        ];
    }
    public function SetFailedUpdateResponse($modelName = null)
    {
        $modelName = $modelName ?? $this->getModelName();
        return [
            'code' => Constant::SERVER_ERROR_CODE,
            'message' => $this->formatMessage(Constant::MESSAGE_UPDATE_FAILED, $modelName),
            'status' => Constant::STATUS_ERROR
        ];
    }

    public function SetNotFoundResponse($modelName = null)
    {
        $modelName = $modelName ?? $this->getModelName();
        return [
            'results' => (object)['values' => null],
            'code' => Constant::NOT_FOUND_CODE,
            'message' => $this->formatMessage(Constant::MESSAGE_NOT_FOUND, $modelName),
            'status' => Constant::STATUS_ERROR
        ];
    }
    public function SetUnknownErrorResponse($modelName = null)
    {
        $modelName = $modelName ?? $this->getModelName();
        return [
            'code' => Constant::SERVER_ERROR_CODE,
            'message' => $this->formatMessage(Constant::MESSAGE_UNKNOWN_ERROR, $modelName),
            'status' => Constant::STATUS_ERROR
        ];
    }
    protected function SetServerErrorResponse()
    {
        return [
            'status' => Constant::STATUS_ERROR,
            'code' => Constant::SERVER_ERROR_CODE,
            'message' => Constant::MESSAGE_SERVER_ERROR,
        ];
    }

    /**
     * Set validation error response for invalid frontend data
     */
    public function SetValidationErrorResponse($message, $code = Constant::BAD_REQUEST_CODE)
    {
        return [
            'status' => Constant::STATUS_ERROR,
            'code' => $code,
            'message' => $message,
            'results' => (object)['values' => null]
        ];
    }

    /**
     * Set missing parameter response
     */
    public function SetMissingParameterResponse($parameterName)
    {
        return $this->SetValidationErrorResponse("{$parameterName} is required", Constant::BAD_REQUEST_CODE);
    }

    /**
     * Set invalid parameter response
     */
    public function SetInvalidParameterResponse($parameterName, $value = null)
    {
        $message = $value ? 
            "Invalid {$parameterName}: {$value}" : 
            "Invalid {$parameterName} provided";
        
        return $this->SetValidationErrorResponse($message, Constant::BAD_REQUEST_CODE);
    }

    /**
     * Helper: Replace placeholders in constant messages
     */
    protected function formatMessage(string $template, string $modelName): string
    {
        // Fallback if modelName is empty
        if (empty($modelName)) {
            $modelName = 'Record';
        }
        return str_replace(':model', $modelName, $template);
    }
    
}

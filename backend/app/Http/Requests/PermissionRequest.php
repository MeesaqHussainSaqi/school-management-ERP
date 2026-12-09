<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $method = $this->method();
        if (in_array($method, ['POST'])) {
            return [
                'name' => 'required|string|max:255',
                'guard_name' => 'sometimes|string|max:50',
            ];
        }
        if (in_array($method, ['PUT', 'PATCH'])) {
            return [
                'id' => 'required|integer|exists:permissions,id',
                'name' => 'required|string|max:255',
                'guard_name' => 'sometimes|string|max:50',
            ];
        }
        return [];
    }
}



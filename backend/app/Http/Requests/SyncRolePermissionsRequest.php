<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SyncRolePermissionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'role_id' => 'required|integer|exists:roles,id',
            'permission_ids' => 'required|array|min:0',
            'permission_ids.*' => 'integer|exists:permissions,id',
        ];
    }
}



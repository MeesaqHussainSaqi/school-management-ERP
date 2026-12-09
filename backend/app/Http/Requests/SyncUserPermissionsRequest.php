<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SyncUserPermissionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|integer|exists:users,id',
            'permission_ids' => 'required|array|min:0',
            'permission_ids.*' => 'integer|exists:permissions,id',
        ];
    }
}



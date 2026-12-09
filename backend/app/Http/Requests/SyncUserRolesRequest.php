<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SyncUserRolesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|integer|exists:users,id',
            'role_ids' => 'required|array|min:0',
            'role_ids.*' => 'integer|exists:roles,id',
        ];
    }
}



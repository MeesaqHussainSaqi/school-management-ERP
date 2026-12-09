<?php
namespace App\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;

class UserMiniResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'    => $this->id,
            'first_name'  => $this->first_name,
            'last_name'  => $this->last_name,
            'personal_email' => $this->personal_email,
            'phone' => $this->phone,
            'address' => $this->address,
            'status' => $this->status,  
        ];
    }
}
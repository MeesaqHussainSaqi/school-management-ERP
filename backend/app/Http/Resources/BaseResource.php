<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\User\UserMiniResource;

class BaseResource extends JsonResource
{
    protected function commonFields(): array
    {
        return [
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'deleted_at' => $this->deleted_at?->format('Y-m-d H:i:s'),

            'created_by' => $this->whenLoaded('createdBy', fn() =>
                new UserMiniResource($this->createdBy)
            ),
            'updated_by' => $this->whenLoaded('updatedBy', fn() =>
                new UserMiniResource($this->updatedBy)
            ),
            'deleted_by' => $this->whenLoaded('deletedBy', fn() =>
                new UserMiniResource($this->deletedBy)
            ),
        ];
    }
}

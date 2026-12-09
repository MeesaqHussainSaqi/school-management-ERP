<?php

namespace App\Http\Resources\LOV;

use App\Http\Resources\BaseResource;
use Illuminate\Support\Facades\Log;

class LOVResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
        ];

        $resourceClass = get_class($this->resource);
        Log::info("LOVResource class", ['class' => $resourceClass]);

        if (strpos($resourceClass, 'City') !== false || (isset($this->resource['country_id']) && isset($this->resource['province_id']))
        ) {
            $data['country_id'] = $this->country_id;
            $data['province_id'] = $this->province_id;
        } elseif (strpos($resourceClass, 'Province') !== false || (isset($this->resource['country_id']) && !isset($this->resource['province_id']))
        ) {
            $data['country_id'] = $this->country_id;
        }

        return array_merge($data, $this->commonFields());
    }
}


<?php

namespace App\Http\Resources\OtherLOV;

use App\Http\Resources\BaseResource;
use Illuminate\Support\Facades\Log;

class OtherLOVResource extends BaseResource
{
    public function toArray($request)
    {
        Log::info("Transforming resource for model: " . class_basename($this->resource));
        $label = null;
        $requested = $request->query('label');
        if (isset($requested)) {
            $fields = array_filter(array_map('trim', explode(',', (string) $requested)));
            $parts = [];
            foreach ($fields as $field) {
                $val = $this->{$field} ?? null;
                if ($val !== null && $val !== '') {
                    $parts[] = $val;
                }
            }
            $label = trim(implode(' ', $parts));
        }

        if (!$label) {
            $classBase = class_basename($this->resource);
            $defaults = [
                'User' => ['first_name', 'last_name'],
                'School' => ['name'],
                'FeeType' => ['name'],
                'Section' => ['name'],
                'SchoolClass' => ['name'],
                'LateFeeRule' => ['name', 'value']

             ];
            Log::info("Using default label fields for model: " . $classBase);
            if (isset($defaults[$classBase])) {
                $parts = [];
                foreach ($defaults[$classBase] as $field) {
                    $val = $this->{$field} ?? null;
                    if ($val !== null && $val !== '') {
                        $parts[] = $val;
                    }
                }
                $label = trim(implode(' ', $parts));
                Log::info("Constructed label for model " . $classBase . ": " . $label);
            }
            else{
                $label = (string) $this->id;
            }
        }

        return [
            'id' => $this->id,
            'name' => $label,
        ];
    }
}



<?php

namespace App\Repositories\OtherLOV;

use Illuminate\Http\Request;

interface OtherLOVRepositoryInterface
{
    public function GetByModel($modelName, array $filters = []);
}

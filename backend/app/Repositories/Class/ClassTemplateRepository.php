<?php
namespace App\Repositories\Class;

use App\Models\ClassTemplate;
use App\Repositories\BaseRepository;
use App\Repositories\Class\ClassTemplateRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClassTemplateRepository extends BaseRepository implements ClassTemplateRepositoryInterface
{
    public function __construct(ClassTemplate $classTemplate, Request $request)
    {
        $this->model = $classTemplate;
        $this->modelName = class_basename($this->model);
    }
}

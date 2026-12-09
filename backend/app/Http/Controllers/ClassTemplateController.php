<?php
namespace App\Http\Controllers;

use App\Configurations\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClassTemplateRequest;
use App\Http\Requests\UserRequest;
use App\Models\ClassTemplate;
use App\Http\Resources\User\UserResource;
use App\Models\SchoolClass;
use App\Services\ClassService;
use App\Services\ClassTemplateService;
use App\Services\SectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClassTemplateController extends Controller
{
    // public function __construct(protected ClassTemplateService $classTemplateService) {}
    public function __construct(protected ClassService $classService, protected SectionService $sectionService) {}

    public function GetAll(ClassTemplateRequest $request)
    {   
        $campusType = $request->input('campus_type');
        if (!$campusType) {
            return response()->json($this->SetValidationErrorResponse('Invalid campus type'));
        }
        $campusType = ucfirst(strtolower($campusType));

        // Mapping
        $map = [
            'Primary' => ['Primary'],
            'Middle' => ['Primary', 'Middle'],
            'Secondary' => ['Primary', 'Middle', 'Secondary'],
            'High Secondary' => ['Primary', 'Middle', 'Secondary', 'High Secondary'],
        ];
        if (!isset($map[$campusType])) {
            return response()->json(
                $this->SetValidationErrorResponse('Invalid campus type')
            );
        }

        $classTemplates = ClassTemplate::where('status', 'active')->whereIn('school_type', $map[$campusType])->get();

        return response()->json($this->SetListResponse($classTemplates,'Class Templates'));
    }
    public function CopyClassTemplate(ClassTemplateRequest $request)
    {
        $schoolId = $request->school_id;
        $campusId = $request->campus_id;
        $academicYear = $request->academic_year;
        $classesData = $request->data;

        DB::beginTransaction();

        try {
            $alreadyExists = SchoolClass::where([
                'school_id' => $schoolId,
                'campus_id' => $campusId,
                'academic_year' => $academicYear,
            ])->exists();

            if ($alreadyExists) {
                return response()->json($this->SetFailedResponse('Classes already created for this year.', Constant::ALREADY_EXISTS_CODE));
            }
            foreach ($classesData as $classData) {

                $classData['school_id'] = $schoolId;
                $classData['campus_id'] = $campusId;
                $classData['academic_year'] = $academicYear;

                $noOfSections = $classData['no_of_sections'] ?? 1;

                $class = $this->classService->create($classData);

                if (!$class) {
                    throw new \Exception('Class creation failed');
                }

                for ($i = 0; $i < $noOfSections; $i++) {
                    $section = $this->sectionService->create([
                        'name' => chr(65 + $i), // A, B, C
                        'class_id' => $class->id,
                        'school_id' => $schoolId,
                        'campus_id' => $campusId,
                        'academic_year' => $academicYear,
                    ]);

                    if (!$section) {
                        throw new \Exception('Section creation failed');
                    }
                }
            }

            DB::commit();

            return response()->json($this->SetSuccessResponse('Classes copied successfully'));

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}

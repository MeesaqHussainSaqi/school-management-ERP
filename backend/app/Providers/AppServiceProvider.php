<?php

namespace App\Providers;

use App\Models\LOV\Designation;
use App\Observers\DesignationObserver;
use App\Repositories\AcademicYear\AcademicYearRepositoryInterface;
use App\Repositories\AcademicYear\AcademicYearRepository;
use App\Repositories\User\UserRepository;
use App\Repositories\User\UserRepositoryInterface;
use App\Repositories\Class\ClassRepository;
use App\Repositories\Class\ClassRepositoryInterface;
use App\Repositories\Section\SectionRepository;
use App\Repositories\Section\SectionRepositoryInterface;
use App\Repositories\School\SchoolRepository;
use App\Repositories\School\SchoolRepositoryInterface;
use App\Repositories\Campus\CampusRepository;
use App\Repositories\Campus\CampusRepositoryInterface;
use App\Repositories\LOV\LOVRepository;
use App\Repositories\LOV\LOVRepositoryInterface;
use App\Repositories\OtherLOV\OtherLOVRepository;
use App\Repositories\OtherLOV\OtherLOVRepositoryInterface;
use App\Repositories\StaffMapping\StaffSchoolMappingRepository;
use App\Repositories\StaffMapping\StaffSchoolMappingRepositoryInterface;
use App\Repositories\Permission\PermissionRepositoryInterface;
use App\Repositories\Permission\PermissionRepository;
use App\Repositories\Role\RoleRepositoryInterface;
use App\Repositories\Role\RoleRepository;
use App\Repositories\Student\StudentProfileRepositoryInterface;
use App\Repositories\Student\StudentProfileRepository;
use App\Repositories\Student\StudentEnrollmentRepositoryInterface;
use App\Repositories\Student\StudentEnrollmentRepository;
use App\Repositories\Student\StudentAcademicRecordRepositoryInterface;
use App\Repositories\Student\StudentAcademicRecordRepository;
use App\Repositories\Student\StudentGuardianRepositoryInterface;
use App\Repositories\Student\StudentGuardianRepository;
use App\Repositories\Event\EventRepositoryInterface;
use App\Repositories\Event\EventRepository;
use App\Repositories\Holiday\HolidayRepositoryInterface;
use App\Repositories\Holiday\HolidayRepository;
use App\Repositories\FeeType\FeeTypeRepositoryInterface;
use App\Repositories\FeeType\FeeTypeRepository;
use App\Repositories\FeeStructure\FeeStructureRepositoryInterface;
use App\Repositories\FeeStructure\FeeStructureRepository;
use App\Repositories\FeeStructureItems\FeeStructureItemsRepositoryInterface;
use App\Repositories\FeeStructureItems\FeeStructureItemsRepository;
use App\Repositories\FeeDiscount\FeeDiscountRepositoryInterface;
use App\Repositories\FeeDiscount\FeeDiscountRepository;
use App\Repositories\FeeInvoice\FeeInvoiceItemsRepository;
use App\Repositories\FeeInvoice\FeeInvoiceItemsRepositoryInterface;
use App\Repositories\FeeInvoice\FeeInvoiceRepositoryInterface;
use App\Repositories\FeeInvoice\FeeInvoiceRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AcademicYearRepositoryInterface::class, AcademicYearRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(ClassRepositoryInterface::class, ClassRepository::class);
        $this->app->bind(SectionRepositoryInterface::class, SectionRepository::class);
        $this->app->bind(SchoolRepositoryInterface::class, SchoolRepository::class);
        $this->app->bind(CampusRepositoryInterface::class, CampusRepository::class);
        $this->app->bind(LOVRepositoryInterface::class, LOVRepository::class);
        $this->app->bind(OtherLOVRepositoryInterface::class, OtherLOVRepository::class);
        $this->app->bind(StaffSchoolMappingRepositoryInterface::class, StaffSchoolMappingRepository::class);
        $this->app->bind(PermissionRepositoryInterface::class, PermissionRepository::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        
        // Student Module Repositories
        $this->app->bind(StudentProfileRepositoryInterface::class, StudentProfileRepository::class);
        $this->app->bind(StudentEnrollmentRepositoryInterface::class, StudentEnrollmentRepository::class);
        $this->app->bind(StudentAcademicRecordRepositoryInterface::class, StudentAcademicRecordRepository::class);
        $this->app->bind(StudentGuardianRepositoryInterface::class, StudentGuardianRepository::class);
        
        // Event Repository
        $this->app->bind(EventRepositoryInterface::class, EventRepository::class);
        
        // Holiday Repository
        $this->app->bind(HolidayRepositoryInterface::class, HolidayRepository::class);
        
        // Fee Module Repositories
        $this->app->bind(FeeTypeRepositoryInterface::class, FeeTypeRepository::class);
        $this->app->bind(FeeStructureRepositoryInterface::class, FeeStructureRepository::class);
        $this->app->bind(FeeStructureItemsRepositoryInterface::class, FeeStructureItemsRepository::class);
        $this->app->bind(FeeDiscountRepositoryInterface::class, FeeDiscountRepository::class);
        $this->app->bind(FeeInvoiceRepositoryInterface::class, FeeInvoiceRepository::class);
        $this->app->bind(FeeInvoiceItemsRepositoryInterface::class, FeeInvoiceItemsRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    // public function boot(): void
    // {
    //     Designation::observe(DesignationObserver::class);
    // }
}

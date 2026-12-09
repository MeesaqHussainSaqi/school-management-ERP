<?php

use App\Http\Controllers\AcademicYearController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\CampusController;
use App\Http\Controllers\LOVController;
use App\Http\Controllers\OtherLOVController;
use App\Http\Controllers\StaffSchoolMappingController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserRolePermissionController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\StudentEnrollmentController;
use App\Http\Controllers\StudentPromotionController;
use App\Http\Controllers\StudentTransferController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ClassTemplateController;
use App\Http\Controllers\FeeTypeController;
use App\Http\Controllers\FeeStructureController;
use App\Http\Controllers\FeeDiscountController;
use App\Http\Controllers\FeeInvoiceController;
use Laravel\Sanctum\PersonalAccessToken;

Route::post('/login', [AuthController::class, 'login']);

    // ─────────────────────────────────────────────
    // GROUP 1: No campus context needed
    // ─────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    //regenrate token on campus selection.
    Route::post('/regenerate-token', [AuthController::class, 'regenrateToken']);
    //Menu should be for all
    Route::get('/user/menu', [ProfileController::class, 'getUserMenu']);
    Route::get('user/campus-mappings', [ProfileController::class, 'getStaffCampusMapping']);// Only for campus selection during login
    Route::post('/schools', [SchoolController::class, 'GetAll'])->name('schools.index');

    Route::get('/global-roles', [RoleController::class, 'getAll']);

    

    Route::post('/user/logout', [AuthController::class, 'logout']);

});
// Route::middleware(['auth:sanctum', 'super_admin'])->group(function () {
//     Route::apiResource('schools', SchoolController::class);
//     Route::apiResource('campuses', CampusController::class);
// });
    
    // ─────────────────────────────────────────────
    // GROUP 2: Campus context required
    // ─────────────────────────────────────────────
Route::middleware(['auth:sanctum', 'set.campus'])->group(function () {

    Route::post('/home', function () {
        return ['message' => 'You are authenticated'];
    })->middleware('permission:home,sanctum');
    
    Route::prefix('/users')->group(function () {
        Route::post('/create', [UserController::class, 'create'])->middleware('permission:users.create,sanctum');
        Route::get('/profile', [UserController::class, 'profile']);

        // Route::post('', [UserController::class, 'GetAll'])->middleware('permission:users.all,sanctum');
        Route::get('/{id}', [UserController::class, 'GetById'])->whereNumber('id')->middleware('permission:users.get-user,sanctum');
        Route::put('', [UserController::class, 'update'])->middleware('permission:users.update,sanctum');
        Route::delete('/{id}', [StaffSchoolMappingController::class, 'delete'])->middleware('permission:users.delete,sanctum');
        
        // Route::get('/abilities', [UserRolePermissionController::class, 'getMyAbilities'])->middleware('permission:users.abilities,sanctum');

        Route::post('', [UserController::class, 'getAll'])->middleware('permission:users.all,sanctum');
        Route::post('/by-school', [UserController::class, 'getBySchoolId'])->middleware('permission:users.school-users,sanctum');
        Route::post('/by-campus', [UserController::class, 'getByCampusId'])->middleware('permission:users.campus-users,sanctum');
        
        // Route::post('/user-mappings', [StaffSchoolMappingController::class, 'getByUserId'])->middleware('permission:users.campus-mappings,sanctum');
        // Route::post('/user-mappings', [UserController::class, 'GetCampusMappingByUserId'])->middleware('permission:users.campus-mappings,sanctum');

        // Legacy role/permission endpoints (global, non-campus-scoped)
        Route::get('/{id}/roles', [UserRolePermissionController::class, 'getUserRoles'])->middleware('permission:users.roles.view,sanctum');
        Route::post('/roles:sync', [UserRolePermissionController::class, 'syncUserRoles'])->middleware('permission:users.roles.sync,sanctum');
        Route::get('/{id}/permissions', [UserRolePermissionController::class, 'getUserDirectPermissions'])->middleware('permission:users.permissions.view,sanctum');
        Route::post('/permissions:sync', [UserRolePermissionController::class, 'syncUserDirectPermissions'])->middleware('permission:users.permissions.sync,sanctum');
        
        // Campus-scoped role endpoints
        Route::get('/{userId}/campuses/{campusId}/roles', [UserRolePermissionController::class, 'getUserRolesAtCampus'])->middleware('permission:users.roles.view,sanctum');
        Route::post('/campuses/roles:sync', [UserRolePermissionController::class, 'syncUserRolesAtCampus'])->middleware('permission:users.roles.sync,sanctum');
        Route::post('/campuses/roles:assign', [UserRolePermissionController::class, 'assignRoleAtCampus'])->middleware('permission:users.roles.sync,sanctum');
        Route::delete('/campuses/roles:remove', [UserRolePermissionController::class, 'removeRoleAtCampus'])->middleware('permission:users.roles.sync,sanctum');
        
        // Campus-scoped permission endpoints
        Route::get('/{userId}/campuses/{campusId}/permissions', [UserRolePermissionController::class, 'getUserDirectPermissionsAtCampus'])->middleware('permission:users.permissions.view,sanctum');
        Route::get('/{userId}/campuses/{campusId}/permissions/all', [UserRolePermissionController::class, 'getUserAllPermissionsAtCampus'])->middleware('permission:users.permissions.view,sanctum');
        Route::post('/campuses/permissions:give', [UserRolePermissionController::class, 'givePermissionAtCampus'])->middleware('permission:users.permissions.sync,sanctum');
        Route::post('/campuses/permissions:revoke', [UserRolePermissionController::class, 'revokePermissionAtCampus'])->middleware('permission:users.permissions.sync,sanctum');
        Route::delete('/campuses/permissions:remove', [UserRolePermissionController::class, 'removeDirectPermissionAtCampus'])->middleware('permission:users.permissions.sync,sanctum');
        
        // User campus overview
        Route::get('/{userId}/campuses/overview', [UserRolePermissionController::class, 'getUserCampusOverview'])->middleware('permission:users.roles.view,sanctum');
        Route::get('/{userId}/campuses', [UserRolePermissionController::class, 'getUserCampuses'])->middleware('permission:users.roles.view,sanctum');
    });
    Route::prefix('/staff-campus-mappings')->group(function () {
        Route::post('/create', [StaffSchoolMappingController::class, 'create'])->middleware('permission:users.campus-mappings.create,sanctum');
        Route::post('', [StaffSchoolMappingController::class, 'getAll'])->middleware('permission:users.campus-mappings.view,sanctum');
        Route::get('/{id}', [StaffSchoolMappingController::class, 'GetById'])->whereNumber('id')->middleware('permission:users.campus-mappings.view,sanctum');
        Route::put('', [StaffSchoolMappingController::class, 'update'])->middleware('permission:users.campus-mappings.update,sanctum');
        Route::delete('/{id}', [StaffSchoolMappingController::class, 'delete'])->middleware('permission:users.campus-mappings.delete,sanctum');
        Route::post('/by-school', [StaffSchoolMappingController::class, 'getBySchoolId'])->middleware('permission:users.campus-mappings.view,sanctum');
        Route::post('/by-campus', [StaffSchoolMappingController::class, 'getByCampusId'])->middleware('permission:users.campus-mappings.view,sanctum');
    });

    Route::prefix('/schools')->group(function () {
        // Campuses routes
        Route::prefix('/campuses')->group(function () {
            
            Route::post('/all', [CampusController::class, 'GetAll'])->middleware('permission:campuses.all,sanctum');
            Route::get('', [CampusController::class, 'GetBySchoolId'])->middleware('permission:campuses.by_school,sanctum');
            Route::get('/{id}', [CampusController::class, 'GetById'])->middleware('permission:campuses.view,sanctum');
            Route::put('', [CampusController::class, 'update'])->middleware('permission:campuses.update,sanctum');
            Route::delete('/{id}', [CampusController::class, 'delete'])->middleware('permission:campuses.delete,sanctum');
        });
        
        Route::post('/create', [SchoolController::class, 'create'])->middleware('permission:schools.create,sanctum')->name('schools.create');
        // Route::post('', [SchoolController::class, 'GetAll'])->middleware('permission:schools.all,sanctum')->name('schools.index');
        
        Route::get('/{id}', [SchoolController::class, 'GetById'])->middleware('permission:schools.view,sanctum');
        Route::put('', [SchoolController::class, 'update'])->middleware('permission:schools.update,sanctum');
        Route::delete('/{id}', [SchoolController::class, 'delete'])->middleware('permission:schools.delete,sanctum');
    });

    Route::prefix('/classes')->group(function () {
        // Sections routes
        Route::prefix('/sections')->group(function () {
            Route::post('/create', [SectionController::class, 'create'])->middleware('permission:sections.create,sanctum');
            Route::get('', [SectionController::class, 'getByClassId'])->middleware('permission:sections.by_class,sanctum');
            Route::get('/{id}', [SectionController::class, 'GetById'])->whereNumber('id')->middleware('permission:sections.view,sanctum');
            Route::put('', [SectionController::class, 'update'])->middleware('permission:sections.update,sanctum');
            Route::delete('/{id}', [SectionController::class, 'delete'])->middleware('permission:sections.delete,sanctum');
        });
        Route::post('/create', [ClassController::class, 'create'])->middleware('permission:classes.create,sanctum');
        Route::post('', [ClassController::class, 'GetByCampusId'])->middleware('permission:classes.by_campus,sanctum');
        Route::get('/{id}', [ClassController::class, 'GetById'])->whereNumber('id')->middleware('permission:classes.view,sanctum');
        Route::put('', [ClassController::class, 'update'])->middleware('permission:classes.update,sanctum');
        Route::delete('/{id}', [ClassController::class, 'delete'])->middleware('permission:classes.delete,sanctum');
    });
    Route::prefix('/class-template')->group(function () {

        Route::get('', [ClassTemplateController::class, 'GetAll'])->middleware('permission:class-template.all,sanctum');
        Route::post('/copy', [ClassTemplateController::class, 'CopyClassTemplate'])->middleware('permission:class-template.copy,sanctum');
    });
    Route::prefix('/lovs')->group(function () {
        Route::post('{model}/create', [LOVController::class, 'create'])->middleware('permission:lovs.create,sanctum');
        Route::put('{model}/update', [LOVController::class, 'Update'])->middleware('permission:lovs.update,sanctum');
        Route::get('', [LOVController::class, 'GetAll'])->middleware('permission:lovs.all,sanctum');
        Route::get('{model}', [LOVController::class, 'GetByModel'])->middleware('permission:lovs.view,sanctum');
        Route::delete('{model}/{id}', [LOVController::class, 'Delete'])->middleware('permission:lovs.delete,sanctum');
    });
    Route::middleware(['auth:sanctum'])->prefix('other/lovs')->group(function () {
        Route::get('{model}', [OtherLOVController::class, 'GetByModel'])->middleware('permission:lovs.other.view,sanctum');
    });

    // Abilities for current user
    Route::get('/abilities', [UserRolePermissionController::class, 'getMyAbilities'])->middleware('permission:users.abilities,sanctum');
    Route::post('abilities/campus', [UserRolePermissionController::class, 'getMyAbilitiesAtCampus'])->middleware('permission:users.abilities,sanctum');

    // Permissions
    Route::prefix('/permissions')->group(function () {
        Route::get('/tree', [PermissionController::class, 'getPermissionsTree'])->middleware('permission:permissions.tree,sanctum');
        Route::post('/create', [PermissionController::class, 'create'])->middleware('permission:permissions.create,sanctum');
        Route::post('', [PermissionController::class, 'GetAll'])->middleware('permission:permissions.all,sanctum');
        Route::get('/{id}', [PermissionController::class, 'GetById'])->middleware('permission:permissions.view,sanctum');
        Route::put('', [PermissionController::class, 'update'])->middleware('permission:permissions.update,sanctum');
        Route::delete('/{id}', [PermissionController::class, 'delete'])->middleware('permission:permissions.delete,sanctum');
    });

    // Roles
    Route::prefix('/roles')->group(function () {
        Route::post('/create', [RoleController::class, 'create'])->middleware('permission:roles.create,sanctum');
        Route::get('', [RoleController::class, 'getAll'])->middleware('permission:roles.view,sanctum');
        Route::post('/campus-roles', [RoleController::class, 'GetCampusRoles'])->middleware('permission:roles.campus-roles.view,sanctum');
        Route::get('/{id}', [RoleController::class, 'GetById'])->middleware('permission:roles.view,sanctum');
        Route::put('', [RoleController::class, 'update'])->middleware('permission:roles.update,sanctum');
        Route::delete('/{id}', [RoleController::class, 'delete'])->middleware('permission:roles.delete,sanctum');
        Route::post('/permissions:sync', [RoleController::class, 'syncPermissions'])->middleware('permission:roles.permissions.sync,sanctum');
    });

    // General sections routes (for admin purposes)
    // Route::prefix('/sections')->group(function () {
    //     // Route::get('', [SectionController::class, 'GetAll']);
    // });

    // Student Management Routes
    Route::prefix('/students')->group(function () {
        // Student Profile Routes
        Route::post('/create', [StudentProfileController::class, 'create'])->middleware('permission:students.create,sanctum');
        Route::post('', [StudentProfileController::class, 'GetByCampusId'])->middleware('permission:students.all,sanctum');
        Route::get('/{id}', [StudentProfileController::class, 'GetById'])->whereNumber('id')->middleware('permission:students.view,sanctum')->name('student.profile.info');
        Route::put('', [StudentProfileController::class, 'update'])->middleware('permission:students.update,sanctum');
        Route::delete('/{id}', [StudentProfileController::class, 'delete'])->middleware('permission:students.delete,sanctum');

        // Student Profile Specific Actions
        Route::post('/search', [StudentProfileController::class, 'SearchByName'])->middleware('permission:students.search,sanctum');
        Route::get('/unique-id', [StudentProfileController::class, 'GetByUniqueId'])->middleware('permission:students.view,sanctum');
        Route::post('/{id}/academic-history', [StudentProfileController::class, 'GetAcademicHistory'])->middleware('permission:students.academic_history,sanctum');
        Route::post('/{id}/enrollment-history', [StudentProfileController::class, 'GetEnrollmentHistory'])->middleware('permission:students.enrollment_history,sanctum');

        // Student Enrollment Routes
        Route::prefix('/enrollments')->group(function () {
            Route::post('/create', [StudentEnrollmentController::class, 'create'])->middleware('permission:students.enrollments.create,sanctum');
            Route::get('/{id}', [StudentEnrollmentController::class, 'GetById'])->whereNumber('id')->middleware('permission:students.enrollments.view,sanctum')->name('student.enrollment.info');
            Route::put('', [StudentEnrollmentController::class, 'update'])->middleware('permission:students.enrollments.update,sanctum');
            
            // Get enrollments by filters
            Route::post('/by-school', [StudentEnrollmentController::class, 'GetBySchoolId'])->middleware('permission:students.enrollments.by_school,sanctum');
            Route::post('/by-campus', [StudentEnrollmentController::class, 'GetByCampusId'])->middleware('permission:students.enrollments.by_campus,sanctum');
            Route::post('/by-class', [StudentEnrollmentController::class, 'GetByClassId'])->middleware('permission:students.enrollments.by_class,sanctum');
            Route::post('/by-section', [StudentEnrollmentController::class, 'GetBySectionId'])->middleware('permission:students.enrollments.by_section,sanctum');
            
            // Enrollment specific actions
            Route::post('/end', [StudentEnrollmentController::class, 'EndEnrollment'])->middleware('permission:students.enrollments.end,sanctum');
            Route::get('/section-capacity', [StudentEnrollmentController::class, 'GetSectionCapacity'])->middleware('permission:students.enrollments.capacity,sanctum');
            Route::get('/by-admission-number', [StudentEnrollmentController::class, 'GetByAdmissionNumber'])->middleware('permission:students.enrollments.view,sanctum');
        });

        // Student Promotion Routes
        Route::prefix('/promotions')->group(function () {
            Route::post('/create', [StudentPromotionController::class, 'create'])->middleware('permission:students.promotions.create,sanctum');
            Route::get('/{id}', [StudentPromotionController::class, 'GetById'])->whereNumber('id')->middleware('permission:students.promotions.view,sanctum');
            
            // Promotion actions
            Route::post('/approve', [StudentPromotionController::class, 'ApprovePromotion'])->middleware('permission:students.promotions.approve,sanctum');
            Route::post('/reject', [StudentPromotionController::class, 'RejectPromotion'])->middleware('permission:students.promotions.reject,sanctum');
            Route::post('/bulk-promote', [StudentPromotionController::class, 'BulkPromote'])->middleware('permission:students.promotions.bulk,sanctum');
            Route::post('/by-academic-year', [StudentPromotionController::class, 'GetByAcademicYear'])->middleware('permission:students.promotions.view,sanctum');
        });

        // Student Transfer Routes
        Route::prefix('/transfers')->group(function () {
            Route::post('/create', [StudentTransferController::class, 'create'])->middleware('permission:students.transfers.create,sanctum');
            Route::get('/{id}', [StudentTransferController::class, 'GetById'])->whereNumber('id')->middleware('permission:students.transfers.view,sanctum');
            
            // Transfer actions
            Route::post('/approve', [StudentTransferController::class, 'ApproveTransfer'])->middleware('permission:students.transfers.approve,sanctum');
            Route::post('/complete', [StudentTransferController::class, 'CompleteTransfer'])->middleware('permission:students.transfers.complete,sanctum');
            Route::post('/cancel', [StudentTransferController::class, 'CancelTransfer'])->middleware('permission:students.transfers.cancel,sanctum');
            Route::put('/clearances', [StudentTransferController::class, 'UpdateClearances'])->middleware('permission:students.transfers.clearances,sanctum');
            Route::post('/by-student', [StudentTransferController::class, 'GetByStudentId'])->middleware('permission:students.transfers.view,sanctum');
        });
    });

    // Attendance Management Routes
    Route::prefix('/attendance')->group(function () {
        Route::post('/mark', [AttendanceController::class, 'markAttendance'])->middleware('permission:attendance.mark,sanctum');
        Route::post('/students', [AttendanceController::class, 'getStudentsForAttendance'])->middleware('permission:attendance.mark,sanctum');
        Route::post('/by-date', [AttendanceController::class, 'getAttendanceByDate'])->middleware('permission:attendance.view,sanctum');
        Route::post('/report', [AttendanceController::class, 'getAttendanceReport'])->middleware('permission:attendance.view,sanctum');
        Route::post('/student-summary', [AttendanceController::class, 'getStudentAttendanceSummary'])->middleware('permission:attendance.view,sanctum');
        Route::post('/class-summary', [AttendanceController::class, 'getClassAttendanceSummary'])->middleware('permission:attendance.view,sanctum');
        Route::delete('/{id}', [AttendanceController::class, 'delete'])->middleware('permission:attendance.delete,sanctum');
    });

    // Subjects Management Routes
    Route::prefix('/subjects')->group(function () {
        Route::post('/create', [SubjectController::class, 'create'])->middleware('permission:subjects.create,sanctum');
        Route::post('', [SubjectController::class, 'GetAll'])->middleware('permission:subjects.all,sanctum');
        Route::post('/by-campus', [SubjectController::class, 'GetByCampus'])->middleware('permission:subjects.view,sanctum');
        Route::get('/{id}', [SubjectController::class, 'GetById'])->whereNumber('id')->middleware('permission:subjects.view,sanctum');
        Route::put('', [SubjectController::class, 'update'])->middleware('permission:subjects.update,sanctum');
        Route::delete('/{id}', [SubjectController::class, 'delete'])->middleware('permission:subjects.delete,sanctum');
    });

    // Events Management Routes
    Route::prefix('/events')->group(function () {
        Route::post('/create', [EventController::class, 'create'])->middleware('permission:events.create,sanctum');
        Route::post('', [EventController::class, 'GetAll'])->middleware('permission:events.all,sanctum');
        Route::post('/date-range', [EventController::class, 'getByDateRange'])->middleware('permission:events.view,sanctum');
        Route::get('/{id}', [EventController::class, 'GetById'])->whereNumber('id')->middleware('permission:events.view,sanctum');
        Route::put('', [EventController::class, 'update'])->middleware('permission:events.update,sanctum');
        Route::delete('/{id}', [EventController::class, 'delete'])->middleware('permission:events.delete,sanctum');
    });

    // Holidays Management Routes
    Route::prefix('/holidays')->group(function () {
        Route::post('/create', [HolidayController::class, 'create'])->middleware('permission:holidays.create,sanctum');
        Route::post('', [HolidayController::class, 'GetAll'])->middleware('permission:holidays.all,sanctum');
        Route::post('/date-range', [HolidayController::class, 'getByDateRange'])->middleware('permission:holidays.view,sanctum');
        Route::get('/{id}', [HolidayController::class, 'GetById'])->whereNumber('id')->middleware('permission:holidays.view,sanctum');
        Route::put('', [HolidayController::class, 'update'])->middleware('permission:holidays.update,sanctum');
        Route::delete('/{id}', [HolidayController::class, 'delete'])->middleware('permission:holidays.delete,sanctum');
    });

    // Calendar - Combined Events and Holidays
    Route::prefix('/calendar')->group(function () {
        Route::post('/data', [CalendarController::class, 'getCalendarData'])->middleware('permission:calendar.view,sanctum');
    });

    // Fee Management Routes
    Route::prefix('/fee-types')->group(function () {
        Route::post('/create', [FeeTypeController::class, 'create'])->middleware('permission:fees-types.create,sanctum');
        Route::post('', [FeeTypeController::class, 'GetByCampusId'])->middleware('permission:fees-types.all,sanctum');
        Route::get('/{id}', [FeeTypeController::class, 'GetById'])->whereNumber('id')->middleware('permission:fees.types.view,sanctum');
        Route::put('', [FeeTypeController::class, 'update'])->middleware('permission:fees-types.update,sanctum');
        Route::delete('/{id}', [FeeTypeController::class, 'delete'])->middleware('permission:fees-types.delete,sanctum');
    });

    Route::prefix('/fee-structure')->group(function () {
        // Fee Structure Item routes (nested)
        Route::prefix('/items')->group(function () {
            Route::post('/create', [FeeStructureItemsController::class, 'create'])->middleware('permission:fees.structures.items.create,sanctum');
            Route::get('/{id}', [FeeStructureItemsController::class, 'GetById'])->whereNumber('id')->middleware('permission:fees.structures.items.view,sanctum');
            Route::get('/structure-items/{id}', [FeeStructureItemsController::class, 'GetByStructureId'])->whereNumber('id')->middleware('permission:fees.structures.items.view,sanctum');
            Route::put('', [FeeStructureItemsController::class, 'update'])->middleware('permission:fees.structures.items.update,sanctum');
            Route::delete('/{id}', [FeeStructureItemsController::class, 'delete'])->middleware('permission:fees.structures.items.delete,sanctum');
        });

        Route::post('/create', [FeeStructureController::class, 'create'])->middleware('permission:fees.structures.create,sanctum');
        Route::post('/clone', [FeeStructureController::class, 'clone'])->middleware('permission:fees.structures.clone,sanctum');
        // Route::post('/by-school', [FeeStructureController::class, 'GetBySchoolId'])->middleware('permission:fees.structures.all,sanctum');
        Route::post('/by-campus', [FeeStructureController::class, 'GetByCampusId'])->middleware('permission:fees.structures.by_campus,sanctum');
        Route::post('/by-class', [FeeStructureController::class, 'GetByClassId'])->middleware('permission:fees.structures.by_class,sanctum');
        Route::get('/{id}', [FeeStructureController::class, 'GetById'])->whereNumber('id')->middleware('permission:fees.structures.view,sanctum');
        Route::put('', [FeeStructureController::class, 'update'])->middleware('permission:fees.structures.update,sanctum');
        Route::delete('/{id}', [FeeStructureController::class, 'delete'])->middleware('permission:fees.structures.delete,sanctum');
    });

    Route::prefix('/fee-discounts')->group(function () {
        Route::post('/create', [FeeDiscountController::class, 'create'])->middleware('permission:fees.discounts.create,sanctum');
        Route::post('', [FeeDiscountController::class, 'GetBySchoolId'])->middleware('permission:fees.discounts.all,sanctum');
        Route::post('/valid', [FeeDiscountController::class, 'GetValidDiscounts'])->middleware('permission:fees.discounts.view,sanctum');
        Route::get('/{id}', [FeeDiscountController::class, 'GetById'])->whereNumber('id')->middleware('permission:fees.discounts.view,sanctum');
        Route::put('', [FeeDiscountController::class, 'update'])->middleware('permission:fees.discounts.update,sanctum');
        Route::delete('/{id}', [FeeDiscountController::class, 'delete'])->middleware('permission:fees.discounts.delete,sanctum');
    });
    Route::prefix('/fee-invoices')->group(function () {
        Route::post('/generate-single', [FeeInvoiceController::class, 'generateSingle']);
        Route::post('/generate-bulk', [FeeInvoiceController::class, 'generateBulk']);
        Route::post('', [FeeInvoiceController::class, 'GetByCampusId']);
        Route::get('/{id}', [FeeInvoiceController::class, 'GetById']);

    Route::prefix('academic-years')->group(function () {
        Route::get('', [AcademicYearController::class, 'index']);
        Route::get('/current', [AcademicYearController::class, 'current']);
        Route::post('/create', [AcademicYearController::class, 'store']);
        Route::put('/{id}', [AcademicYearController::class, 'update']);
        Route::delete('/{id}', [AcademicYearController::class, 'destroy']);
        Route::post('/{id}/set-current', [AcademicYearController::class, 'setCurrent']);
    });
        
});
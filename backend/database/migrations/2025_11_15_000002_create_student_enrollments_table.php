<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('student_enrollments', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('student_profile_id');
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('campus_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('section_id');
            
            // ============================================
            // ENROLLMENT DETAILS
            // ============================================
            $table->string('admission_number')->unique(); // School-specific admission number
            $table->string('roll_number')->nullable(); // Class roll number
            $table->string('academic_year'); // e.g., "2024-2025"
            $table->date('enrollment_date');
            $table->date('enrollment_end_date')->nullable(); // When they left/promoted
            
            // ============================================
            // ENROLLMENT TYPE
            // ============================================
            $table->enum('enrollment_type', [
                'new_admission',      // First time admission
                'promotion',          // Promoted from previous class
                'transfer_in',        // Transferred from another school
                'transfer_campus',    // Transferred from another campus (same school)
                're_admission'        // Re-admitted after leaving
            ])->default('new_admission');
            
            $table->unsignedBigInteger('previous_enrollment_id')->nullable(); // Link to previous enrollment
            $table->string('previous_school_name')->nullable(); // If transferred from external school
            $table->text('previous_school_details')->nullable();
            
            // ============================================
            // CURRENT STATUS
            // ============================================
            $table->enum('status', [
                'active',           // Currently enrolled
                'promoted',         // Promoted to next class
                'transferred',      // Transferred to another school/campus
                'graduated',        // Completed education
                'suspended',        // Temporarily suspended
                'expelled',         // Permanently removed
                'dropped_out',      // Student left voluntarily
                'on_leave'          // Temporary leave
            ])->default('active');
            
            $table->boolean('is_current')->default(true); // Quick flag for current enrollment
            
            // ============================================
            // EXIT INFORMATION
            // ============================================
            $table->date('left_date')->nullable();
            $table->text('leaving_reason')->nullable();
            $table->string('leaving_certificate_number')->nullable();
            $table->date('leaving_certificate_date')->nullable();
            
            // ============================================
            // FINANCIAL
            // ============================================
            $table->decimal('fee_discount_percentage', 5, 2)->default(0.00);
            $table->string('fee_discount_reason')->nullable();
            $table->boolean('is_scholarship')->default(false);
            $table->string('scholarship_type')->nullable();
            $table->decimal('scholarship_amount', 10, 2)->nullable();
            
            // ============================================
            // TRANSPORT
            // ============================================
            $table->boolean('transport_required')->default(false);
            $table->string('pickup_point')->nullable();
            $table->string('drop_point')->nullable();
            $table->string('route_number')->nullable();
            
            // ============================================
            // ADDITIONAL
            // ============================================
            $table->text('current_address')->nullable(); // Can change per enrollment
            $table->json('extra_curricular_activities')->nullable();
            $table->text('remarks')->nullable();
            $table->json('settings')->nullable();
            
            // ============================================
            // TIMESTAMPS & AUDIT
            // ============================================
            $table->timestamps();
            $table->softDeletes();
            AddDefaultColumns($table);
            
            // ============================================
            // INDEXES
            // ============================================
            $table->index('student_profile_id');
            $table->index('school_id');
            $table->index('campus_id');
            $table->index('class_id');
            $table->index('section_id');
            $table->index('admission_number');
            $table->index('academic_year');
            $table->index('status');
            $table->index('is_current');
            $table->index(['school_id', 'campus_id', 'is_current']);
            $table->index(['student_profile_id', 'is_current']);
            $table->index(['class_id', 'section_id', 'academic_year']);
            
            // Foreign keys
            // $table->foreign('student_profile_id')->references('id')->on('student_profiles')->onDelete('cascade');
            // $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
            // $table->foreign('campus_id')->references('id')->on('campuses')->onDelete('cascade');
            // $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
            // $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
            // $table->foreign('previous_enrollment_id')->references('id')->on('student_enrollments')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_enrollments');
    }
};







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
        Schema::create('student_promotions', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // REFERENCES
            // ============================================
            $table->unsignedBigInteger('student_profile_id');
            $table->unsignedBigInteger('from_enrollment_id');
            $table->unsignedBigInteger('to_enrollment_id')->nullable();
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('campus_id');
            
            // ============================================
            // FROM DETAILS
            // ============================================
            $table->unsignedBigInteger('from_class_id');
            $table->unsignedBigInteger('from_section_id');
            $table->string('from_academic_year');
            
            // ============================================
            // TO DETAILS
            // ============================================
            $table->unsignedBigInteger('to_class_id')->nullable();
            $table->unsignedBigInteger('to_section_id')->nullable();
            $table->string('to_academic_year')->nullable();
            
            // ============================================
            // PROMOTION DETAILS
            // ============================================
            $table->enum('promotion_type', [
                'regular',              // Regular promotion to next class
                'skip_grade',           // Skipped a grade (exceptional)
                'detained',             // Failed, repeat same class
                'conditional',          // Conditionally promoted
                'graduated'             // Completed final class
            ])->default('regular');
            
            $table->date('promotion_date');
            $table->unsignedBigInteger('academic_record_id')->nullable(); // Reference to academic record
            
            // ============================================
            // ACADEMIC CRITERIA
            // ============================================
            $table->decimal('percentage', 5, 2)->nullable();
            $table->string('grade')->nullable();
            $table->integer('class_rank')->nullable();
            $table->decimal('attendance_percentage', 5, 2)->nullable();
            
            // ============================================
            // STATUS & APPROVAL
            // ============================================
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->date('approved_date')->nullable();
            
            // ============================================
            // CONDITIONS (for conditional promotions)
            // ============================================
            $table->json('conditions')->nullable(); // e.g., ["Must pass Math supplementary exam"]
            $table->boolean('conditions_met')->default(false);
            $table->date('conditions_review_date')->nullable();
            
            // ============================================
            // REMARKS
            // ============================================
            $table->text('remarks')->nullable();
            $table->text('principal_remarks')->nullable();
            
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
            $table->index('from_enrollment_id');
            $table->index('to_enrollment_id');
            $table->index('school_id');
            $table->index('campus_id');
            $table->index('from_academic_year');
            $table->index('to_academic_year');
            $table->index('promotion_type');
            $table->index('status');
            
            // Foreign keys
            // $table->foreign('student_profile_id')->references('id')->on('student_profiles')->onDelete('cascade');
            // $table->foreign('from_enrollment_id')->references('id')->on('student_enrollments')->onDelete('cascade');
            // $table->foreign('to_enrollment_id')->references('id')->on('student_enrollments')->onDelete('set null');
            // $table->foreign('academic_record_id')->references('id')->on('student_academic_records')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_promotions');
    }
};






